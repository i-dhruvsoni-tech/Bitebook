/**
 * Bitebook - Recipe Detail Interactivity
 * Features: Serving Scaler, Checklist, Countdown Timers, Cook Mode & Shopping List
 */

document.addEventListener('DOMContentLoaded', () => {
    const recipeData = window.Bitebook_RECIPE_DATA || {
        title: document.title,
        ingredients: [],
        steps: []
    };

    // ----------------------------------------------------
    // 1. Dynamic Servings Scaler
    // ----------------------------------------------------
    const servingsDisplay = document.getElementById('servingsCount');
    const decreaseBtn = document.getElementById('servingsDecrease');
    const increaseBtn = document.getElementById('servingsIncrease');
    const ingredientItems = document.querySelectorAll('.ingredient-item');

    if (servingsDisplay && ingredientItems.length > 0) {
        const baseServings = parseInt(servingsDisplay.textContent, 10) || 4;
        let currentServings = baseServings;

        // Store base amounts
        const baseData = Array.from(ingredientItems).map(item => {
            const textEl = item.querySelector('.ingredient-text');
            const text = textEl ? textEl.textContent.trim() : '';
            
            // Regex to parse quantities like "400g", "2.5 cups", "1/2 tsp", "4"
            const match = text.match(/^([\d\.\/]+)\s*([a-zA-Z%]*)(.*)$/);
            return {
                element: textEl,
                originalText: text,
                amount: match ? parseFraction(match[1]) : null,
                unit: match ? match[2] : '',
                rest: match ? match[3] : text
            };
        });

        function parseFraction(str) {
            if (str.includes('/')) {
                const parts = str.split('/');
                return parseFloat(parts[0]) / parseFloat(parts[1]);
            }
            return parseFloat(str);
        }

        function formatAmount(val) {
            if (val === null || isNaN(val)) return '';
            if (Math.abs(val - Math.round(val)) < 0.05) return Math.round(val);
            return (Math.round(val * 10) / 10).toString();
        }

        function updateServings(newServings) {
            if (newServings < 1 || newServings > 20) return;
            currentServings = newServings;
            servingsDisplay.textContent = currentServings;

            const ratio = currentServings / baseServings;

            baseData.forEach(item => {
                if (item.amount !== null && item.element) {
                    const scaled = item.amount * ratio;
                    const formatted = formatAmount(scaled);
                    item.element.textContent = `${formatted} ${item.unit} ${item.rest}`.trim();
                }
            });
        }

        if (decreaseBtn) decreaseBtn.addEventListener('click', () => updateServings(currentServings - 1));
        if (increaseBtn) increaseBtn.addEventListener('click', () => updateServings(currentServings + 1));
    }

    // ----------------------------------------------------
    // 2. Ingredients Checklist Strike-through
    // ----------------------------------------------------
    ingredientItems.forEach(item => {
        const checkbox = item.querySelector('input[type="checkbox"]');
        if (checkbox) {
            item.addEventListener('click', (e) => {
                if (e.target !== checkbox) checkbox.checked = !checkbox.checked;
                item.classList.toggle('checked', checkbox.checked);
            });
        }
    });

    // ----------------------------------------------------
    // 3. Step Countdown Timers (Method Section)
    // ----------------------------------------------------
    function setupTimerButton(btn) {
        let timerInterval = null;
        let totalSeconds = parseInt(btn.getAttribute('data-minutes'), 10) * 60;
        let remaining = totalSeconds;

        btn.addEventListener('click', () => {
            if (timerInterval) {
                // Pause
                clearInterval(timerInterval);
                timerInterval = null;
                btn.innerHTML = `â–¶ Resume (${formatSeconds(remaining)})`;
                btn.classList.remove('timer-active');
                btn.classList.add('timer-paused');
            } else {
                // Start
                btn.classList.remove('timer-paused');
                btn.classList.add('timer-active');
                timerInterval = setInterval(() => {
                    remaining--;
                    if (remaining <= 0) {
                        clearInterval(timerInterval);
                        timerInterval = null;
                        btn.innerHTML = 'â° Time is up!';
                        btn.classList.remove('timer-active');
                        btn.classList.add('timer-done');
                        if (window.showToast) window.showToast('Step timer finished!', 'success');
                    } else {
                        btn.innerHTML = `â¸ ${formatSeconds(remaining)}`;
                    }
                }, 1000);
            }
        });
    }

    function formatSeconds(secs) {
        const m = Math.floor(secs / 60);
        const s = secs % 60;
        return `${m}:${s < 10 ? '0' : ''}${s}`;
    }

    document.querySelectorAll('.btn-step-timer').forEach(setupTimerButton);

    // ----------------------------------------------------
    // 4. Print Recipe Handler
    // ----------------------------------------------------
    const printBtn = document.getElementById('printRecipeBtn');
    if (printBtn) {
        printBtn.addEventListener('click', () => window.print());
    }

    // ----------------------------------------------------
    // 5. Add to Shopping List
    // ----------------------------------------------------
    function addToShoppingList() {
        const ingredients = [];
        ingredientItems.forEach(item => {
            const label = item.querySelector('.ingredient-text');
            if (label) {
                const text = label.textContent.trim();
                if (text) ingredients.push(text);
            }
        });

        if (ingredients.length === 0 && Array.isArray(recipeData.ingredients)) {
            ingredients.push(...recipeData.ingredients);
        }

        if (ingredients.length === 0) {
            if (window.showToast) window.showToast('No ingredients found to add.', 'error');
            return;
        }

        // Store in localStorage
        const stored = JSON.parse(localStorage.getItem('Bitebook_shopping_list') || '[]');
        let addedCount = 0;
        ingredients.forEach(ing => {
            if (!stored.some(item => item.name.toLowerCase() === ing.toLowerCase())) {
                stored.push({
                    id: Date.now() + Math.random().toString(36).substr(2, 5),
                    name: ing,
                    recipe: recipeData.title || '',
                    checked: false
                });
                addedCount++;
            }
        });
        localStorage.setItem('Bitebook_shopping_list', JSON.stringify(stored));

        // Sync with backend if endpoint exists
        fetch('ajax/shopping-list.php?action=add_bulk', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ items: ingredients, recipe: recipeData.title })
        }).catch(() => {});

        if (window.showToast) {
            window.showToast(`Added ${ingredients.length} ingredients to Shopping List! ðŸ›’`, 'success');
        } else {
            alert(`Added ${ingredients.length} ingredients to your Shopping List!`);
        }
    }

    const addShoppingBtn1 = document.getElementById('addAllToShoppingListBtn');
    const addShoppingBtn2 = document.getElementById('sidebarAddShoppingListBtn');
    if (addShoppingBtn1) addShoppingBtn1.addEventListener('click', addToShoppingList);
    if (addShoppingBtn2) addShoppingBtn2.addEventListener('click', addToShoppingList);

    // ----------------------------------------------------
    // 6. Interactive "Cook Mode" (Fullscreen Step Wizard)
    // ----------------------------------------------------
    const cookModal = document.getElementById('cookModeModal');
    const startCookBtns = document.querySelectorAll('.btn-start-cook-mode');
    const closeCookBtn = document.getElementById('closeCookModeBtn');
    const cookPrevBtn = document.getElementById('cookPrevBtn');
    const cookNextBtn = document.getElementById('cookNextBtn');
    const cookSpeechBtn = document.getElementById('cookSpeechBtn');
    const cookWakeLockBtn = document.getElementById('cookWakeLockBtn');

    const cookStepBadge = document.getElementById('cookStepBadge');
    const cookStepText = document.getElementById('cookStepText');
    const cookCurrentStepNum = document.getElementById('cookCurrentStepNum');
    const cookTotalStepsNum = document.getElementById('cookTotalStepsNum');
    const cookProgressFill = document.getElementById('cookProgressFill');
    const cookTimerArea = document.getElementById('cookTimerArea');
    const cookTimerBtn = document.getElementById('cookTimerBtn');
    const cookTimerLabel = document.getElementById('cookTimerLabel');

    const steps = (recipeData.steps && recipeData.steps.length > 0)
        ? recipeData.steps
        : Array.from(document.querySelectorAll('.step-text')).map(el => el.textContent.trim());

    let currentStepIdx = 0;
    let wakeLock = null;
    let wizardTimerInterval = null;

    if (cookModal && steps.length > 0) {
        if (cookTotalStepsNum) cookTotalStepsNum.textContent = steps.length;

        function openCookMode() {
            currentStepIdx = 0;
            updateCookStep();
            cookModal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
            requestWakeLock();
        }

        function closeCookMode() {
            cookModal.style.display = 'none';
            document.body.style.overflow = '';
            if (window.speechSynthesis) window.speechSynthesis.cancel();
            releaseWakeLock();
            if (wizardTimerInterval) {
                clearInterval(wizardTimerInterval);
                wizardTimerInterval = null;
            }
        }

        function updateCookStep() {
            const stepText = steps[currentStepIdx] || '';
            const stepNum = currentStepIdx + 1;

            if (cookStepBadge) cookStepBadge.textContent = stepNum;
            if (cookCurrentStepNum) cookCurrentStepNum.textContent = stepNum;
            if (cookStepText) cookStepText.textContent = stepText;

            const progress = (stepNum / steps.length) * 100;
            if (cookProgressFill) cookProgressFill.style.width = `${progress}%`;

            if (cookPrevBtn) cookPrevBtn.disabled = currentStepIdx === 0;
            if (cookNextBtn) {
                if (currentStepIdx === steps.length - 1) {
                    cookNextBtn.innerHTML = 'ðŸŽ‰ Finish Cooking!';
                    cookNextBtn.classList.add('btn-finish');
                } else {
                    cookNextBtn.innerHTML = 'Next Step &rarr;';
                    cookNextBtn.classList.remove('btn-finish');
                }
            }

            // Wizard Step Timer
            if (wizardTimerInterval) {
                clearInterval(wizardTimerInterval);
                wizardTimerInterval = null;
            }

            const match = stepText.match(/(\d+)\s*(?:min|minute)/i);
            if (match && cookTimerArea && cookTimerBtn) {
                cookTimerArea.style.display = 'block';
                const mins = parseInt(match[1], 10);
                let remaining = mins * 60;
                cookTimerLabel.textContent = `Start ${mins}-Minute Timer`;
                cookTimerBtn.className = 'btn btn-step-timer';

                // Clone button to remove previous listeners
                const newBtn = cookTimerBtn.cloneNode(true);
                cookTimerBtn.parentNode.replaceChild(newBtn, cookTimerBtn);

                newBtn.addEventListener('click', () => {
                    if (wizardTimerInterval) {
                        clearInterval(wizardTimerInterval);
                        wizardTimerInterval = null;
                        newBtn.innerHTML = `â–¶ Resume (${formatSeconds(remaining)})`;
                        newBtn.classList.remove('timer-active');
                        newBtn.classList.add('timer-paused');
                    } else {
                        newBtn.classList.remove('timer-paused');
                        newBtn.classList.add('timer-active');
                        wizardTimerInterval = setInterval(() => {
                            remaining--;
                            if (remaining <= 0) {
                                clearInterval(wizardTimerInterval);
                                wizardTimerInterval = null;
                                newBtn.innerHTML = 'â° Time is up!';
                                newBtn.classList.remove('timer-active');
                                newBtn.classList.add('timer-done');
                                if (window.showToast) window.showToast('Cook timer finished!', 'success');
                            } else {
                                newBtn.innerHTML = `â¸ ${formatSeconds(remaining)}`;
                            }
                        }, 1000);
                    }
                });
            } else if (cookTimerArea) {
                cookTimerArea.style.display = 'none';
            }
        }

        // Voice Read Aloud
        function speakCurrentStep() {
            if (!('speechSynthesis' in window)) {
                if (window.showToast) window.showToast('Speech not supported on this browser.', 'warning');
                return;
            }
            window.speechSynthesis.cancel();
            const textToSpeak = `Step ${currentStepIdx + 1}. ${steps[currentStepIdx]}`;
            const utterance = new SpeechSynthesisUtterance(textToSpeak);
            utterance.rate = 0.95;
            utterance.pitch = 1.0;
            window.speechSynthesis.speak(utterance);
            if (cookSpeechBtn) {
                cookSpeechBtn.textContent = 'ðŸ”Š Speaking...';
                utterance.onend = () => { cookSpeechBtn.textContent = 'ðŸ”Š Speak'; };
            }
        }

        // Wake Lock API
        async function requestWakeLock() {
            if ('wakeLock' in navigator) {
                try {
                    wakeLock = await navigator.wakeLock.request('screen');
                    if (cookWakeLockBtn) cookWakeLockBtn.textContent = 'ðŸ’¡ Awake: ON';
                } catch (err) {}
            }
        }

        function releaseWakeLock() {
            if (wakeLock) {
                wakeLock.release().catch(() => {});
                wakeLock = null;
                if (cookWakeLockBtn) cookWakeLockBtn.textContent = 'ðŸ’¡ Keep Awake';
            }
        }

        startCookBtns.forEach(btn => btn.addEventListener('click', openCookMode));
        if (closeCookBtn) closeCookBtn.addEventListener('click', closeCookMode);

        if (cookPrevBtn) {
            cookPrevBtn.addEventListener('click', () => {
                if (currentStepIdx > 0) {
                    currentStepIdx--;
                    updateCookStep();
                }
            });
        }

        if (cookNextBtn) {
            cookNextBtn.addEventListener('click', () => {
                if (currentStepIdx < steps.length - 1) {
                    currentStepIdx++;
                    updateCookStep();
                } else {
                    // Celebration finish
                    if (window.showToast) {
                        window.showToast('ðŸŽ‰ Bravo! You finished cooking this recipe!', 'success');
                    }
                    closeCookMode();
                    const reviewSection = document.getElementById('reviews');
                    if (reviewSection) reviewSection.scrollIntoView({ behavior: 'smooth' });
                }
            });
        }

        if (cookSpeechBtn) cookSpeechBtn.addEventListener('click', speakCurrentStep);
        if (cookWakeLockBtn) {
            cookWakeLockBtn.addEventListener('click', () => {
                if (wakeLock) {
                    releaseWakeLock();
                    if (window.showToast) window.showToast('Screen keep-awake disabled.', 'info');
                } else {
                    requestWakeLock();
                    if (window.showToast) window.showToast('Screen keep-awake enabled!', 'success');
                }
            });
        }

        // Keyboard Controls
        window.addEventListener('keydown', (e) => {
            if (cookModal.style.display !== 'flex') return;
            if (e.key === 'ArrowRight' || e.key === ' ') {
                e.preventDefault();
                cookNextBtn.click();
            } else if (e.key === 'ArrowLeft') {
                e.preventDefault();
                cookPrevBtn.click();
            } else if (e.key === 'Escape') {
                closeCookMode();
            }
        });
    }
});

