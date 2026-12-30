(() => {
  const image = document.getElementById('slideImage');
  const empty = document.getElementById('emptyState');
  const caption = document.getElementById('slideCaption');
  const name = document.getElementById('visitorName');
  const status = document.getElementById('slideStatus');
  let currentId = null;
  let requestBusy = false;

  async function refreshSlide() {
    if (requestBusy) return;
    requestBusy = true;
    try {
      const response = await fetch(window.SLIDESHOW_API + '?_=' + Date.now(), { cache: 'no-store' });
      if (!response.ok) throw new Error('Slideshow request failed');
      const data = await response.json();
      if (!data.active) {
        currentId = null;
        image.classList.add('d-none');
        caption.classList.add('d-none');
        empty.classList.remove('d-none');
        status.textContent = 'Waiting for a visitor photo';
      } else if (String(data.photo_id) !== String(currentId)) {
        currentId = data.photo_id;
        image.src = data.photo_url + '&v=' + Date.now();
        name.textContent = data.name;
        empty.classList.add('d-none');
        image.classList.remove('d-none');
        caption.classList.remove('d-none');
        status.textContent = 'Now showing · ' + Math.ceil(data.remaining_seconds / 60) + ' min remaining';
      } else {
        status.textContent = 'Now showing · ' + Math.ceil(data.remaining_seconds / 60) + ' min remaining';
      }
    } catch (error) {
      status.textContent = 'Reconnecting…';
    } finally {
      requestBusy = false;
    }
  }
  refreshSlide();
  setInterval(refreshSlide, 3000);
})();
