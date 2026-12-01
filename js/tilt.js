// Find every game image box on the page
const cards = document.querySelectorAll('.thumb');

cards.forEach(function (card) {

  // Runs every time the mouse moves over this card
  card.addEventListener('mousemove', function (event) {
    const box = card.getBoundingClientRect();   // position and size of the card
    const x = event.clientX - box.left;         // mouse position inside the card, from the left
    const y = event.clientY - box.top;          // mouse position inside the card, from the top

    // x / box.width is 0 at the left edge and 1 at the right edge.
    // Subtract 0.5 so the middle is 0, then multiply to get degrees (max 15).
    const rotateY = ((x / box.width) - 0.5) * 30;
    const rotateX = ((y / box.height) - 0.5) * -30;

    card.style.transform =
      'perspective(600px) rotateX(' + rotateX + 'deg) rotateY(' + rotateY + 'deg) scale(1.05)';

    // tell the CSS where the shine should be
    card.style.setProperty('--mx', (x / box.width * 100) + '%');
    card.style.setProperty('--my', (y / box.height * 100) + '%');
  });

  // Runs when the mouse leaves the card: back to normal
  card.addEventListener('mouseleave', function () {
    card.style.transform = '';
  });
});