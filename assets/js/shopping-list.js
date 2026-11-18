/**
 * Bitebook - Shopping List Interactivity
 * Features: LocalStorage + DB Sync, Item Toggling, Custom Add, WhatsApp Sharing
 */

document.addEventListener('DOMContentLoaded', () => {
    const listUl = document.getElementById('shoppingListUl');
    const emptyState = document.getElementById('emptyShoppingState');
    const itemsSummary = document.getElementById('itemsSummary');
    const addForm = document.getElementById('addCustomItemForm');
    const customInput = document.getElementById('customItemInput');
    const clearAllBtn = document.getElementById('clearAllBtn');
    const shareWhatsAppBtn = document.getElementById('shareWhatsAppBtn');

    // Retrieve from LocalStorage and DB
    let localItems = JSON.parse(localStorage.getItem('Bitebook_shopping_list') || '[]');
    const dbItems = window.DB_SHOPPING_ITEMS || [];

    // Merge DB items into local if present
    if (dbItems.length > 0) {
        dbItems.forEach(dbItem => {
            if (!localItems.some(item => item.name.toLowerCase() === dbItem.ingredient.toLowerCase())) {
                localItems.push({
                    id: 'db_' + dbItem.id,
                    dbId: dbItem.id,
                    name: dbItem.ingredient,
                    checked: !!parseInt(dbItem.is_checked, 10)
                });
            }
        });
    }

    function saveItems() {
        localStorage.setItem('Bitebook_shopping_list', JSON.stringify(localItems));
        render();
    }

    function render() {
        listUl.innerHTML = '';
        if (localItems.length === 0) {
            emptyState.style.display = 'block';
            itemsSummary.textContent = '0 items';
            return;
        }

        emptyState.style.display = 'none';
        const pendingCount = localItems.filter(i => !i.checked).length;
        itemsSummary.textContent = `${pendingCount} remaining / ${localItems.length} total`;

        // Sort unchecked first, checked at bottom
        const sorted = [...localItems].sort((a, b) => (a.checked === b.checked ? 0 : a.checked ? 1 : -1));

        sorted.forEach(item => {
            const li = document.createElement('li');
            li.className = `shopping-item ${item.checked ? 'checked' : ''}`;
            li.innerHTML = `
                <input type="checkbox" id="chk_${item.id}" ${item.checked ? 'checked' : ''}>
                <label for="chk_${item.id}" class="shopping-item-name">${escapeHtml(item.name)}</label>
                <button type="button" class="shopping-item-del" title="Remove Item">&times;</button>
            `;

            // Checkbox Toggle
            const chk = li.querySelector('input[type="checkbox"]');
            chk.addEventListener('change', () => {
                item.checked = chk.checked;
                saveItems();
                if (item.dbId) {
                    fetch('ajax/shopping-list.php?action=toggle', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ id: item.dbId, checked: item.checked })
                    }).catch(() => {});
                }
            });

            // Delete item
            const delBtn = li.querySelector('.shopping-item-del');
            delBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                localItems = localItems.filter(i => i.id !== item.id);
                saveItems();
                if (item.dbId) {
                    fetch('ajax/shopping-list.php?action=delete', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ id: item.dbId })
                    }).catch(() => {});
                }
            });

            listUl.appendChild(li);
        });
    }

    // Add Custom Item
    if (addForm) {
        addForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const val = customInput.value.trim();
            if (!val) return;

            const newItem = {
                id: Date.now().toString(),
                name: val,
                checked: false
            };
            localItems.unshift(newItem);
            saveItems();
            customInput.value = '';

            // DB Sync
            fetch('ajax/shopping-list.php?action=add_bulk', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ items: [val] })
            }).catch(() => {});

            if (window.showToast) window.showToast('Item added to list!', 'success');
        });
    }

    // Clear All Items
    if (clearAllBtn) {
        clearAllBtn.addEventListener('click', () => {
            if (localItems.length === 0) return;
            if (confirm('Clear your entire shopping list?')) {
                localItems = [];
                saveItems();
                fetch('ajax/shopping-list.php?action=clear', { method: 'POST' }).catch(() => {});
                if (window.showToast) window.showToast('Shopping list cleared.', 'info');
            }
        });
    }

    // Share via WhatsApp
    if (shareWhatsAppBtn) {
        shareWhatsAppBtn.addEventListener('click', () => {
            const pending = localItems.filter(i => !i.checked);
            if (pending.length === 0) {
                alert('No remaining items to buy in your shopping list!');
                return;
            }

            let msg = `ðŸ›’ *Bitebook Grocery & Shopping List*\n\n`;
            pending.forEach((item, idx) => {
                msg += `${idx + 1}. [ ] ${item.name}\n`;
            });
            msg += `\n_Generated with Bitebook (Digital Culinary Book)_`;

            const waUrl = `https://wa.me/?text=${encodeURIComponent(msg)}`;
            window.open(waUrl, '_blank');
        });
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    render();
});

