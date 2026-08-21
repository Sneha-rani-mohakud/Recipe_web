function filterRecipes(category, event) {
    const cards = document.querySelectorAll('.recipe-card');
    const buttons = document.querySelectorAll('.filter-btn');

    // Update active button state
    buttons.forEach(btn => btn.classList.remove('active'));
    if (event) {
        event.target.classList.add('active');
    }

    // Show/Hide Recipe Cards based on data-category attribute
    cards.forEach(card => {
        const itemCategory = card.getAttribute('data-category');
        if (category === 'all' || itemCategory === category) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
}