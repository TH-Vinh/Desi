document.addEventListener('DOMContentLoaded', function() {
    const items = document.querySelectorAll('.item');
    const itemContents = document.querySelectorAll('.item-content');
    
    items.forEach((item, index) => {
      item.addEventListener('click', function() {
        itemContents.forEach(content => {
          content.classList.remove('active');
        });
        itemContents[index].classList.add('active');
      });
    });
  });