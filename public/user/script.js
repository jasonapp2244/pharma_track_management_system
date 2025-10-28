document.addEventListener("DOMContentLoaded", function () {
    const tabs = document.querySelectorAll('.tab');
    const contents = document.querySelectorAll('.news-content');
  
    tabs.forEach(tab => {
      tab.addEventListener('click', () => {
        tabs.forEach(t => t.classList.remove('active'));
        contents.forEach(c => c.style.display = 'none');
  
        tab.classList.add('active');
        document.getElementById(tab.dataset.tab).style.display = 'flex';
      });
    });
  
    // Show default tab
    contents.forEach(c => c.style.display = 'none');
    document.getElementById('all').style.display = 'flex';
  });
  

  

  