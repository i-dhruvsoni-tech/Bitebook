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
    const currentLang = window.CURRENT_LANG || 'en';
    const i18n = window.SHOPPING_I18N || {
        itemsZero: '0 items',
        remainingTotal: '{pending} remaining / {total} total',
        itemAdded: 'Item added to list!',
        confirmClear: 'Clear your entire shopping list?',
        cleared: 'Shopping list cleared.',
        noRemaining: 'No remaining items to buy in your shopping list!',
        removeItem: 'Remove Item'
    };

    // Bilingual phrase & unit dictionary for translating stored English ingredients on display
    const INGREDIENT_TERMS = {
        hi: [
            ['to taste', 'स्वादानुसार'],
            ['finely chopped', 'बारीक कटा हुआ'],
            ['freshly grated', 'ताजा कद्दूकस किया हुआ'],
            ['grated', 'कद्दूकस किया हुआ'],
            ['chopped', 'कटा हुआ'],
            ['slit lengthwise', 'लंबाई में कटी हुई'],
            ['cross-slit', 'चीरा लगा हुआ'],
            ['peeled & cubed', 'छिला और टुकड़ों में कटा'],
            ['peeled & cross-slit', 'छिला और चीरा लगा हुआ'],
            ['stringed and halved', 'रेशे निकालकर आधा कटा'],
            ['sifted', 'छना हुआ'],
            ['crushed between palms', 'हथेलियों से मसला हुआ'],
            ['crushed', 'कुटा हुआ'],
            ['warm water', 'गुनगुना पानी'],
            ['groundnut oil', 'मूंगफली का तेल'],
            ['mustard seeds (rai)', 'राई (सरसों के दाने)'],
            ['mustard seeds', 'राई (सरसों के दाने)'],
            ['cumin seeds (jeera)', 'जीरा'],
            ['cumin seeds', 'जीरा'],
            ['carom seeds (ajwain)', 'अजवाइन'],
            ['ajwain (carom seeds)', 'अजवाइन'],
            ['white sesame seeds (til)', 'सफेद तिल'],
            ['white sesame seeds', 'सफेद तिल'],
            ['sesame seeds', 'तिल'],
            ['curry leaves', 'कड़ी पत्ता'],
            ['coriander leaves', 'हरा धनिया'],
            ['cilantro coriander', 'हरा धनिया'],
            ['fenugreek (methi) leaves', 'मेथी के पत्ते'],
            ['green chilies', 'हरी मिर्च'],
            ['green chili', 'हरी मिर्च'],
            ['ginger-green chili paste', 'अदरक-हरी मिर्च का पेस्ट'],
            ['turmeric powder', 'हल्दी पाउडर'],
            ['red chili powder', 'लाल मिर्च पाउडर'],
            ['coriander-cumin powder', 'धनिया-जीरा पाउडर'],
            ['asafoetida (hing)', 'हींग'],
            ['citric acid', 'नींबू का फूल (सिट्रिक एसिड)'],
            ['eno fruit salt', 'इनो फ्रूट सॉल्ट'],
            ['baking soda', 'बेकिंग सोडा'],
            ['gram flour', 'बेसन'],
            ['besan', 'बेसन'],
            ['whole wheat flour', 'गेहूं का आटा'],
            ['chickpea sev', 'बेसन की सेव'],
            ['ratlami or moti sev', 'रतलामी या मोटी सेव'],
            ['ripe red tomatoes', 'पके लाल टमाटर'],
            ['tomatoes', 'टमाटर'],
            ['baby brinjals (eggplants)', 'छोटे बैंगन'],
            ['baby potatoes', 'छोटे आलू'],
            ['purple yam (kand)', 'रतालू (कंद)'],
            ['surti papdi', 'सुरती पापड़ी'],
            ['toovar lilva', 'तुवर के दाने (लीलवा)'],
            ['green garlic (hara lehsun)', 'हरा लहसुन'],
            ['jaggery powder', 'गुड़ पाउडर'],
            ['jaggery', 'गुड़'],
            ['fresh coconut', 'ताजा नारियल'],
            ['coconut', 'नारियल'],
            ['curd (yogurt)', 'दही'],
            ['yogurt', 'दही'],
            ['curd', 'दही'],
            ['sugar', 'चीनी'],
            ['salt', 'नमक'],
            ['water', 'पानी'],
            ['oil', 'तेल'],
            ['ghee', 'घी'],
            ['thick spicy', 'गाढ़ी मसालेदार'],
            ['fresh', 'ताजा'],
            ['large', 'बड़े'],
            ['small', 'छोटे'],
            ['tbsp', 'बड़े चम्मच'],
            ['tsp', 'छोटे चम्मच'],
            ['cups', 'कप'],
            ['cup', 'कप']
        ],
        gu: [
            ['to taste', 'સ્વાદ મુજબ'],
            ['finely chopped', 'ઝીણું સમારેલું'],
            ['freshly grated', 'તાજું છીણેલું'],
            ['grated', 'છીણેલું'],
            ['chopped', 'સમારેલું'],
            ['slit lengthwise', 'ઊભી ચીરેલી'],
            ['cross-slit', 'ચીરો મૂકેલા'],
            ['peeled & cubed', 'છાલ ઉતારી ટુકડા કરેલા'],
            ['peeled & cross-slit', 'છાલ ઉતારી ચીરો મૂકેલા'],
            ['stringed and halved', 'રેસા કાઢી અડધી કરેલી'],
            ['sifted', 'ચાળેલો'],
            ['crushed between palms', 'હથેળીથી મસળેલો'],
            ['crushed', 'કચરેલું'],
            ['warm water', 'હૂંફાળું પાણી'],
            ['groundnut oil', 'સીંગતેલ'],
            ['mustard seeds (rai)', 'રાઈ'],
            ['mustard seeds', 'રાઈ'],
            ['cumin seeds (jeera)', 'જીરું'],
            ['cumin seeds', 'જીરું'],
            ['carom seeds (ajwain)', 'અજમો'],
            ['ajwain (carom seeds)', 'અજમો'],
            ['white sesame seeds (til)', 'સફેદ તલ'],
            ['white sesame seeds', 'સફેદ તલ'],
            ['sesame seeds', 'તલ'],
            ['curry leaves', 'મીઠો લીમડો'],
            ['coriander leaves', 'લીલા ધાણા (કોથમરી)'],
            ['cilantro coriander', 'કોથમરી'],
            ['fenugreek (methi) leaves', 'તાજી મેથીની ભાજી'],
            ['green chilies', 'લીલા મરચાં'],
            ['green chili', 'લીલું મરચું'],
            ['ginger-green chili paste', 'આદુ-મરચાની પેસ્ટ'],
            ['turmeric powder', 'હળદર'],
            ['red chili powder', 'લાલ મરચું પાવડર'],
            ['coriander-cumin powder', 'ધાણાજીરું'],
            ['asafoetida (hing)', 'હિંગ'],
            ['citric acid', 'લીંબુના ફૂલ'],
            ['eno fruit salt', 'ઈનો ફ્રૂટ સોલ્ટ'],
            ['baking soda', 'ખાવાનો સોડા'],
            ['gram flour', 'ચણાનો લોટ'],
            ['besan', 'ચણાનો લોટ (બેસન)'],
            ['whole wheat flour', 'ઘઉંનો લોટ'],
            ['chickpea sev', 'ચણાની સેવ'],
            ['ratlami or moti sev', 'રતલામી કે જાડી સેવ'],
            ['ripe red tomatoes', 'પાકાં લાલ ટામેટાં'],
            ['tomatoes', 'ટામેટાં'],
            ['baby brinjals (eggplants)', 'નાના રવૈયા (રીંગણ)'],
            ['baby potatoes', 'નાના બટેટા'],
            ['purple yam (kand)', 'રતાળુ'],
            ['surti papdi', 'સુરતી પાપડી'],
            ['toovar lilva', 'તુવેરના લીલવા'],
            ['green garlic (hara lehsun)', 'લીલું લસણ'],
            ['jaggery powder', 'ગોળનો ભૂકો'],
            ['jaggery', 'ગોળ'],
            ['fresh coconut', 'તાજું નાળિયેર'],
            ['coconut', 'નાળિયેર'],
            ['curd (yogurt)', 'દહીં'],
            ['yogurt', 'દહીં'],
            ['curd', 'દહીં'],
            ['sugar', 'ખાંડ'],
            ['salt', 'મીઠું'],
            ['water', 'પાણી'],
            ['oil', 'તેલ'],
            ['ghee', 'ઘી'],
            ['thick spicy', 'જાડી તીખી'],
            ['fresh', 'તાજું'],
            ['large', 'મોટા'],
            ['small', 'નાના'],
            ['tbsp', 'મોટી ચમચી'],
            ['tsp', 'નાની ચમચી'],
            ['cups', 'કપ'],
            ['cup', 'કપ']
        ]
    };

    function translateIngredientDisplay(text) {
        if (!text || currentLang === 'en' || !INGREDIENT_TERMS[currentLang]) return text;
        let result = text;
        for (const [enTerm, localTerm] of INGREDIENT_TERMS[currentLang]) {
            const escaped = enTerm.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
            const regex = new RegExp(`\\b${escaped}\\b`, 'gi');
            result = result.replace(regex, localTerm);
        }
        return result;
    }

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
            itemsSummary.textContent = i18n.itemsZero;
            return;
        }

        emptyState.style.display = 'none';
        const pendingCount = localItems.filter(i => !i.checked).length;
        itemsSummary.textContent = i18n.remainingTotal
            .replace('{pending}', pendingCount)
            .replace('{total}', localItems.length);

        // Sort unchecked first, checked at bottom
        const sorted = [...localItems].sort((a, b) => (a.checked === b.checked ? 0 : a.checked ? 1 : -1));

        sorted.forEach(item => {
            const displayName = translateIngredientDisplay(item.name);
            const li = document.createElement('li');
            li.className = `shopping-item ${item.checked ? 'checked' : ''}`;
            li.innerHTML = `
                <input type="checkbox" id="chk_${item.id}" ${item.checked ? 'checked' : ''}>
                <label for="chk_${item.id}" class="shopping-item-name">${escapeHtml(displayName)}</label>
                <button type="button" class="shopping-item-del" title="${escapeHtml(i18n.removeItem)}">&times;</button>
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

            // DB Sync and capture inserted dbId
            fetch('ajax/shopping-list.php?action=add_bulk', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ items: [val] })
            })
            .then(r => r.json())
            .then(data => {
                if (data.success && Array.isArray(data.ids) && data.ids[0]) {
                    newItem.dbId = data.ids[0];
                    localStorage.setItem('Bitebook_shopping_list', JSON.stringify(localItems));
                }
            })
            .catch(() => {});

            if (window.showToast) window.showToast(i18n.itemAdded, 'success');
        });
    }

    // Clear All Items
    if (clearAllBtn) {
        clearAllBtn.addEventListener('click', () => {
            if (localItems.length === 0) return;
            if (confirm(i18n.confirmClear)) {
                localItems = [];
                saveItems();
                fetch('ajax/shopping-list.php?action=clear', { method: 'POST' }).catch(() => {});
                if (window.showToast) window.showToast(i18n.cleared, 'info');
            }
        });
    }

    // Share via WhatsApp
    if (shareWhatsAppBtn) {
        shareWhatsAppBtn.addEventListener('click', () => {
            const pending = localItems.filter(i => !i.checked);
            if (pending.length === 0) {
                alert(i18n.noRemaining);
                return;
            }

            let msg = `🛒 *Bitebook Grocery & Shopping List*\n\n`;
            pending.forEach((item, idx) => {
                msg += `${idx + 1}. [ ] ${translateIngredientDisplay(item.name)}\n`;
            });
            msg += `\n_Generated with Bitebook (Digital Culinary Book)_`;

            const waUrl = `https://wa.me/?text=${encodeURIComponent(msg)}`;
            window.open(waUrl, '_blank');
        });
    }

    // ----------------------------------------------------
    // Quick Shopping / Instant Grocery Checkout
    // ----------------------------------------------------
    const openQuickShopBtn = document.getElementById('openQuickShopBtn');
    const quickShopModal = document.getElementById('quickShopModal');
    const closeQuickShopBtn = document.getElementById('closeQuickShopBtn');
    const qsCheckoutView = document.getElementById('qsCheckoutView');
    const qsSuccessView = document.getElementById('qsSuccessView');
    const qsBasketItems = document.getElementById('qsBasketItems');
    const qsBasketCount = document.getElementById('qsBasketCount');
    const qsSubtotalEl = document.getElementById('qsSubtotal');
    const qsDeliveryFeeEl = document.getElementById('qsDeliveryFee');
    const qsTotalEl = document.getElementById('qsTotal');
    const quickShopForm = document.getElementById('quickShopForm');
    const qsUpiBox = document.getElementById('qsUpiBox');
    const qsCardBox = document.getElementById('qsCardBox');
    const qsDoneBtn = document.getElementById('qsDoneBtn');
    const recentOrdersSection = document.getElementById('recentOrdersSection');
    const recentOrdersList = document.getElementById('recentOrdersList');

    let recentOrders = Array.isArray(window.DB_RECENT_ORDERS) ? [...window.DB_RECENT_ORDERS] : [];
    try {
        const localOrders = JSON.parse(localStorage.getItem('Bitebook_quick_orders') || '[]');
        localOrders.forEach(lo => {
            if (!recentOrders.some(ro => ro.order_code === lo.order_code)) {
                recentOrders.unshift(lo);
            }
        });
    } catch (e) {}

    function estimatePrice(name) {
        const lower = (name || '').toLowerCase();
        if (/(ghee|saffron|kesar|pistachio|almond|cashew|kaju|badam|pista|oil|paneer|cheese|butter)/.test(lower)) return 95;
        if (/(besan|flour|atta|rice|dal|lentil|moong|toovar|papdi|undhiyu|yam|coconut)/.test(lower)) return 65;
        if (/(tomato|potato|onion|brinjal|methi|coriander|garlic|ginger|chili|lemon|papaya|curd|yogurt|milk|sev)/.test(lower)) return 40;
        if (/(salt|turmeric|cumin|mustard|ajwain|hing|sugar|jaggery|sesame|spice|masala|baking|eno|water)/.test(lower)) return 25;
        return 45;
    }

    function renderRecentOrders() {
        if (!recentOrdersSection || !recentOrdersList) return;
        if (recentOrders.length === 0) {
            recentOrdersSection.style.display = 'none';
            return;
        }
        recentOrdersSection.style.display = 'block';
        recentOrdersList.innerHTML = '';
        recentOrders.slice(0, 5).forEach(ord => {
            let itemsArr = [];
            try {
                itemsArr = typeof ord.items === 'string' ? JSON.parse(ord.items) : (ord.items || []);
            } catch (e) {}
            const payLabel = (ord.payment_method || 'cod').toUpperCase();
            const card = document.createElement('div');
            card.style.cssText = 'background: var(--bg-card, #fff); border: 1px solid var(--border-color); border-radius: 12px; padding: 14px 18px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;';
            card.innerHTML = `
                <div>
                    <div style="font-weight: 700; color: var(--text-primary); font-size: 0.95rem;">
                        #${escapeHtml(ord.order_code)} &bull; <span style="color: #10B981;">${escapeHtml(ord.status || 'confirmed')}</span>
                    </div>
                    <div style="font-size: 0.82rem; color: var(--text-muted); margin-top: 2px;">
                        ${itemsArr.length} items &bull; ${escapeHtml(ord.address)}, ${escapeHtml(ord.city)} (${escapeHtml(ord.pincode)}) &bull; ${escapeHtml(payLabel)}
                    </div>
                </div>
                <div style="font-weight: 700; font-size: 1.05rem; color: var(--primary);">
                    ₹${parseFloat(ord.total_amount || 0).toFixed(0)}
                </div>
            `;
            recentOrdersList.appendChild(card);
        });
    }

    if (openQuickShopBtn && quickShopModal) {
        openQuickShopBtn.addEventListener('click', () => {
            const pending = localItems.filter(i => !i.checked);
            if (pending.length === 0) {
                alert(i18n.noItemsOrder || i18n.noRemaining);
                return;
            }

            qsCheckoutView.style.display = 'grid';
            qsSuccessView.style.display = 'none';
            qsBasketItems.innerHTML = '';

            let subtotal = 0;
            pending.forEach(item => {
                const price = estimatePrice(item.name);
                subtotal += price;
                const row = document.createElement('div');
                row.style.cssText = 'display: flex; justify-content: space-between; align-items: center; gap: 10px; font-size: 0.85rem; padding: 6px 8px; background: var(--bg-card, #fff); border-radius: 8px; border: 1px solid var(--border-color);';
                row.innerHTML = `
                    <span style="color: var(--text-primary); flex: 1;">${escapeHtml(translateIngredientDisplay(item.name))}</span>
                    <strong style="color: var(--text-primary); white-space: nowrap;">₹${price}</strong>
                `;
                qsBasketItems.appendChild(row);
            });

            const deliveryFee = subtotal >= 499 ? 0 : 29;
            const total = subtotal + deliveryFee;

            qsBasketCount.textContent = pending.length;
            qsSubtotalEl.textContent = `₹${subtotal}`;
            qsDeliveryFeeEl.textContent = deliveryFee === 0 ? (i18n.freeText || 'FREE') : `₹${deliveryFee}`;
            qsTotalEl.textContent = `₹${total}`;

            quickShopModal.style.display = 'flex';
        });
    }

    if (closeQuickShopBtn && quickShopModal) {
        closeQuickShopBtn.addEventListener('click', () => {
            quickShopModal.style.display = 'none';
        });
    }

    if (qsDoneBtn && quickShopModal) {
        qsDoneBtn.addEventListener('click', () => {
            quickShopModal.style.display = 'none';
        });
    }

    // Payment method toggle
    document.querySelectorAll('input[name="qs_payment"]').forEach(radio => {
        radio.addEventListener('change', () => {
            const val = radio.value;
            if (qsUpiBox) qsUpiBox.style.display = val === 'upi' ? 'block' : 'none';
            if (qsCardBox) qsCardBox.style.display = val === 'card' ? 'block' : 'none';
        });
    });

    if (quickShopForm) {
        quickShopForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const pending = localItems.filter(i => !i.checked);
            if (pending.length === 0) return;

            const paymentMethod = quickShopForm.querySelector('input[name="qs_payment"]:checked')?.value || 'cod';
            let paymentDetail = '';
            if (paymentMethod === 'upi') {
                paymentDetail = document.getElementById('qsUpiId')?.value.trim() || '';
            } else if (paymentMethod === 'card') {
                paymentDetail = document.getElementById('qsCardNum')?.value.trim() || '';
            }

            const payload = {
                customer_name: document.getElementById('qsName')?.value.trim() || '',
                phone: document.getElementById('qsPhone')?.value.trim() || '',
                address: document.getElementById('qsAddress')?.value.trim() || '',
                city: document.getElementById('qsCity')?.value.trim() || '',
                pincode: document.getElementById('qsPincode')?.value.trim() || '',
                delivery_note: document.getElementById('qsNote')?.value.trim() || '',
                payment_method: paymentMethod,
                payment_detail: paymentDetail,
                items: pending.map(i => ({ name: i.name, dbId: i.dbId || null }))
            };

            const btn = document.getElementById('placeQuickOrderBtn');
            const origText = btn.textContent;
            btn.disabled = true;
            btn.textContent = '...';

            try {
                const res = await fetch('ajax/quick-order.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload)
                });
                const data = await res.json();

                if (data.success && data.order) {
                    // Mark ordered items as checked
                    const orderedNames = new Set(pending.map(p => p.name));
                    localItems.forEach(item => {
                        if (orderedNames.has(item.name)) {
                            item.checked = true;
                        }
                    });
                    saveItems();

                    // Save order locally for guests & immediate display
                    recentOrders.unshift(data.order);
                    localStorage.setItem('Bitebook_quick_orders', JSON.stringify(recentOrders.slice(0, 5)));
                    renderRecentOrders();

                    // Show receipt
                    const receiptEl = document.getElementById('qsReceiptDetails');
                    if (receiptEl) {
                        receiptEl.innerHTML = `
                            <div style="display:flex; justify-content:space-between; margin-bottom:6px;"><span>Order ID:</span> <strong>#${escapeHtml(data.order.order_code)}</strong></div>
                            <div style="display:flex; justify-content:space-between; margin-bottom:6px;"><span>ETA:</span> <strong style="color:#10B981;">${escapeHtml(data.order.eta)}</strong></div>
                            <div style="display:flex; justify-content:space-between; margin-bottom:6px;"><span>Name:</span> <strong>${escapeHtml(data.order.customer_name)} (${escapeHtml(data.order.phone)})</strong></div>
                            <div style="margin-bottom:6px;"><span>Address:</span> <strong>${escapeHtml(data.order.address)}, ${escapeHtml(data.order.city)} - ${escapeHtml(data.order.pincode)}</strong></div>
                            <div style="display:flex; justify-content:space-between; margin-bottom:6px;"><span>Payment:</span> <strong>${escapeHtml(data.order.payment_method.toUpperCase())} ${data.order.payment_detail ? '(' + escapeHtml(data.order.payment_detail) + ')' : ''}</strong></div>
                            <div style="display:flex; justify-content:space-between; border-top:1px dashed var(--border-color); padding-top:8px; margin-top:8px; font-size:1.05rem;"><strong>Total:</strong> <strong style="color:var(--primary);">₹${data.order.total_amount}</strong></div>
                        `;
                    }

                    qsCheckoutView.style.display = 'none';
                    qsSuccessView.style.display = 'block';
                } else {
                    alert(data.error || 'Could not place order. Please check your details.');
                }
            } catch (err) {
                console.error(err);
                alert('Network error placing order. Please try again.');
            } finally {
                btn.disabled = false;
                btn.textContent = origText;
            }
        });
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    render();
    renderRecentOrders();
});

