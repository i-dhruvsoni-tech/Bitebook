/**
 * Bitebook - Meal Planner Interactivity
 * Features: Assign Dish to Slot, Persistent LocalStorage + DB Sync, Clear Slot, Reset Week, Shopping List Export
 */

document.addEventListener('DOMContentLoaded', () => {
    const assignModal = document.getElementById('assignDishModal');
    const closeAssignBtn = document.getElementById('closeAssignModalBtn');
    const modalSlotTarget = document.getElementById('modalSlotTarget');
    const searchInput = document.getElementById('recipeSearchModalInput');
    const pickerItems = document.querySelectorAll('.recipe-picker-item');
    const exportShoppingBtn = document.getElementById('exportPlanToShoppingBtn');
    const clearWeekBtn = document.getElementById('clearWeekBtn');

    let activeDay = null;
    let activeMeal = null;

    // Load Local Plan
    let localPlan = {};
    try {
        localPlan = JSON.parse(localStorage.getItem('Bitebook_meal_plan') || '{}');
    } catch (e) {
        localPlan = {};
    }

    // Merge server DB plans into local storage if available
    const dbPlans = window.DB_USER_MEAL_PLANS || {};
    const siteUrl = window.SITE_URL || '';

    for (const d in dbPlans) {
        if (!localPlan[d]) localPlan[d] = {};
        for (const m in dbPlans[d]) {
            const item = dbPlans[d][m];
            const imgSrc = (item.image && (item.image.startsWith('http') || item.image.startsWith('/')))
                ? item.image
                : `${siteUrl}/uploads/${item.image}`;
            
            const totalMins = (parseInt(item.prep_time, 10) || 0) + (parseInt(item.cook_time, 10) || 0);
            localPlan[d][m] = {
                id: item.recipe_id,
                title: item.title,
                slug: item.slug,
                image: imgSrc,
                time: totalMins > 0 ? `${totalMins} min` : '20 min'
            };
        }
    }
    localStorage.setItem('Bitebook_meal_plan', JSON.stringify(localPlan));

    function renderSlotDish(slotContent, day, meal, dish) {
        const dishUrl = dish.slug ? `recipe.php?slug=${dish.slug}` : `recipe.php?id=${dish.id}`;
        slotContent.innerHTML = `
            <div class="planned-recipe-item" data-recipe-id="${dish.id}">
                <img src="${dish.image}" alt="${escapeHtml(dish.title)}" class="planned-thumb">
                <div class="planned-info">
                    <a href="${dishUrl}" class="planned-title" target="_blank">${escapeHtml(dish.title)}</a>
                    <span class="planned-meta">â±ï¸ ${dish.time}</span>
                </div>
                <button type="button" class="btn-clear-slot" title="Remove Dish">&times;</button>
            </div>
        `;
    }

    // Reconcile and render all slots on DOM
    document.querySelectorAll('.meal-slot').forEach(slot => {
        const day = slot.getAttribute('data-day');
        const meal = slot.getAttribute('data-meal');
        const slotContent = slot.querySelector('.meal-slot-content');

        if (localPlan[day] && localPlan[day][meal]) {
            renderSlotDish(slotContent, day, meal, localPlan[day][meal]);
        }
    });

    // Open Assign Modal
    document.addEventListener('click', (e) => {
        const assignBtn = e.target.closest('.btn-assign-slot');
        if (assignBtn) {
            activeDay = assignBtn.getAttribute('data-day');
            activeMeal = assignBtn.getAttribute('data-meal');
            modalSlotTarget.textContent = `${activeDay} ${activeMeal.charAt(0).toUpperCase() + activeMeal.slice(1)}`;
            assignModal.style.display = 'flex';
            if (searchInput) {
                searchInput.value = '';
                filterPickerItems('');
                searchInput.focus();
            }
        }

        // Clear Single Slot
        const clearBtn = e.target.closest('.btn-clear-slot');
        if (clearBtn) {
            const slot = clearBtn.closest('.meal-slot');
            const day = slot.getAttribute('data-day');
            const meal = slot.getAttribute('data-meal');
            const slotContent = slot.querySelector('.meal-slot-content');
            
            // Remove from localPlan
            if (localPlan[day] && localPlan[day][meal]) {
                delete localPlan[day][meal];
                localStorage.setItem('Bitebook_meal_plan', JSON.stringify(localPlan));
            }

            slotContent.innerHTML = `
                <button type="button" class="btn-assign-slot" data-day="${day}" data-meal="${meal}">
                    + Plan ${meal.charAt(0).toUpperCase() + meal.slice(1)}
                </button>
            `;

            // DB Sync
            fetch('ajax/meal-plan.php?action=clear_slot', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ day, meal })
            }).catch(() => {});

            if (window.showToast) window.showToast('Dish removed from slot.', 'info');
        }
    });

    if (closeAssignBtn) {
        closeAssignBtn.addEventListener('click', () => {
            assignModal.style.display = 'none';
        });
    }

    // Modal Search Filter
    if (searchInput) {
        searchInput.addEventListener('input', () => {
            filterPickerItems(searchInput.value.toLowerCase().trim());
        });
    }

    function filterPickerItems(term) {
        pickerItems.forEach(item => {
            const title = (item.getAttribute('data-title') || '').toLowerCase();
            item.style.display = title.includes(term) ? 'flex' : 'none';
        });
    }

    // Select Dish from Modal
    pickerItems.forEach(item => {
        item.addEventListener('click', () => {
            if (!activeDay || !activeMeal) return;

            const id = item.getAttribute('data-id');
            const title = item.getAttribute('data-title');
            const slug = item.getAttribute('data-slug');
            const image = item.getAttribute('data-image');
            const time = item.getAttribute('data-time');

            // Save to LocalStorage
            if (!localPlan[activeDay]) localPlan[activeDay] = {};
            localPlan[activeDay][activeMeal] = { id, title, slug, image, time };
            localStorage.setItem('Bitebook_meal_plan', JSON.stringify(localPlan));

            const slot = document.querySelector(`.meal-slot[data-day="${activeDay}"][data-meal="${activeMeal}"]`);
            if (slot) {
                const slotContent = slot.querySelector('.meal-slot-content');
                renderSlotDish(slotContent, activeDay, activeMeal, localPlan[activeDay][activeMeal]);
            }

            // DB Sync
            fetch('ajax/meal-plan.php?action=set_slot', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ day: activeDay, meal: activeMeal, recipe_id: id })
            }).catch(() => {});

            assignModal.style.display = 'none';
            if (window.showToast) window.showToast(`Planned "${title}" for ${activeDay}!`, 'success');
        });
    });

    // Reset Week
    if (clearWeekBtn) {
        clearWeekBtn.addEventListener('click', () => {
            if (confirm('Clear all planned meals for the week?')) {
                localPlan = {};
                localStorage.removeItem('Bitebook_meal_plan');

                document.querySelectorAll('.meal-slot').forEach(slot => {
                    const day = slot.getAttribute('data-day');
                    const meal = slot.getAttribute('data-meal');
                    const slotContent = slot.querySelector('.meal-slot-content');
                    slotContent.innerHTML = `
                        <button type="button" class="btn-assign-slot" data-day="${day}" data-meal="${meal}">
                            + Plan ${meal.charAt(0).toUpperCase() + meal.slice(1)}
                        </button>
                    `;
                });

                fetch('ajax/meal-plan.php?action=clear_week', { method: 'POST' }).catch(() => {});
                if (window.showToast) window.showToast('Weekly meal plan reset.', 'info');
            }
        });
    }

    // Export All Ingredients from Planned Meals to Shopping List
    if (exportShoppingBtn) {
        exportShoppingBtn.addEventListener('click', () => {
            const plannedRecipeIds = new Set();
            document.querySelectorAll('.planned-recipe-item').forEach(el => {
                const id = el.getAttribute('data-recipe-id');
                if (id) plannedRecipeIds.add(parseInt(id, 10));
            });

            if (plannedRecipeIds.size === 0) {
                alert('No recipes currently planned in your week. Assign some dishes first!');
                return;
            }

            const allRecipes = window.ALL_Bitebook_RECIPES || [];
            const collectedIngredients = [];

            plannedRecipeIds.forEach(id => {
                const found = allRecipes.find(r => parseInt(r.id, 10) === id);
                if (found && found.ingredients) {
                    try {
                        const parsed = typeof found.ingredients === 'string' ? JSON.parse(found.ingredients) : found.ingredients;
                        if (Array.isArray(parsed)) {
                            collectedIngredients.push(...parsed);
                        }
                    } catch (e) {}
                }
            });

            if (collectedIngredients.length === 0) {
                alert('No ingredient data found for planned recipes.');
                return;
            }

            // Save to LocalStorage shopping list
            const stored = JSON.parse(localStorage.getItem('Bitebook_shopping_list') || '[]');
            collectedIngredients.forEach(ing => {
                if (!stored.some(i => i.name.toLowerCase() === ing.toLowerCase())) {
                    stored.push({
                        id: Date.now() + Math.random().toString(36).substr(2, 5),
                        name: ing,
                        checked: false
                    });
                }
            });
            localStorage.setItem('Bitebook_shopping_list', JSON.stringify(stored));

            // Sync to DB
            fetch('ajax/shopping-list.php?action=add_bulk', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ items: collectedIngredients })
            }).catch(() => {});

            if (window.showToast) {
                window.showToast(`Exported ${collectedIngredients.length} ingredients to Shopping List! ðŸ›’`, 'success');
            } else {
                alert(`Exported ${collectedIngredients.length} ingredients to your Shopping List!`);
            }
        });
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
});

