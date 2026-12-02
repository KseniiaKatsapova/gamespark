const container = document.getElementById('starRating');

// Only run on pages that have the stars (other pages load this file too)
if (container) {
  const stars = container.querySelectorAll('.star');
  const ratingInput = document.getElementById('ratingInput');
  let current = Number(container.dataset.current) || 0;

  // Light up the first `count` stars
  function paint(count) {
    stars.forEach(star => {
      star.classList.toggle('filled', Number(star.dataset.value) <= count);
    });
  }

  stars.forEach(star => {
    // Hover: preview this rating
    star.addEventListener('mouseenter', () => {
      paint(Number(star.dataset.value));
    });

    // Click: choose this rating
    star.addEventListener('click', () => {
      current = Number(star.dataset.value);
      ratingInput.value = current;
      paint(current);
      confetti(star);
    });
  });

  // Mouse leaves the row: go back to the chosen rating
  container.addEventListener('mouseleave', () => {
    paint(current);
  });

  // On page load: show the saved rating (used by edit.php)
  paint(current);
}

const golds = ['#f5b301', '#ffd700', '#ffcc33', '#e6a800'];

function confetti(origin) {
  const rect = origin.getBoundingClientRect();
  const x = rect.left + rect.width / 2;
  const y = rect.top + rect.height / 2;

  for (let i = 0; i < 24; i++) {
    const piece = document.createElement('span');
    piece.className = 'confetti';
    piece.style.left = x + 'px';
    piece.style.top = y + 'px';
    piece.style.background = golds[Math.floor(Math.random() * golds.length)];
    document.body.appendChild(piece);

    const angle = Math.random() * Math.PI * 2;
    const distance = 40 + Math.random() * 80;
    const dx = Math.cos(angle) * distance;
    const dy = Math.sin(angle) * distance - 60;
    const spin = Math.random() * 720;

    piece.animate(
      [
        { transform: 'translate(0, 0) rotate(0deg)', opacity: 1 },
        { transform: `translate(${dx}px, ${dy}px) rotate(${spin / 2}deg)`, opacity: 1, offset: 0.6 },
        { transform: `translate(${dx}px, ${dy + 120}px) rotate(${spin}deg)`, opacity: 0 }
      ],
      { duration: 1500, easing: 'ease-out' }
    ).onfinish = () => piece.remove();
  }
}