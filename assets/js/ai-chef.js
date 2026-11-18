/**
 * Bitebook - AI Chef Assistant Interactivity
 * Features: Natural Language Ingredient Processing, Multi-Language Speech Recognition, Catalog Matching, AI Recipes
 */

document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('aiChefForm');
    const promptInput = document.getElementById('aiPromptInput');
    const voiceBtn = document.getElementById('aiVoiceBtn');
    const voiceStatus = document.getElementById('voiceStatusText');
    const loadingState = document.getElementById('aiLoadingState');
    const resultsContainer = document.getElementById('aiResultsContainer');
    const detectedPills = document.getElementById('aiDetectedPills');
    const catalogGrid = document.getElementById('aiCatalogGrid');
    const catalogCount = document.getElementById('aiCatalogCount');
    const creationsGrid = document.getElementById('aiCreationsGrid');
    const presetChips = document.querySelectorAll('.preset-chip');
    const sharePlanBtn = document.getElementById('aiSharePlanBtn');

    const currentLang = window.BitebookCurrentLang || 'en';

    // Localized dictionary for JS UI
    const i18n = {
        en: {
            voiceIdle: 'Voice Input',
            voiceListening: 'Listening...',
            voiceCaptured: 'Voice captured!',
            match: 'Match',
            ready: 'Ready',
            missing: 'Missing',
            allReady: 'All Ingredients in Kitchen!',
            cookDish: 'Cook Dish',
            addMissing: 'Add Missing',
            addedMissingToast: (n) => `Added ${n} missing items to Shopping List!`,
            flavorProfile: 'Flavor Profile:',
            chefHack: "Chef's Secret Hack:",
            prepSteps: 'Quick Preparation Steps:',
            readAloud: 'Read Aloud',
            reading: 'Reading...',
            addToPlan: 'Add to Meal Plan',
            dishesReady: (n) => `${n} dishes ready or near-ready`,
            noMatches: 'No exact database recipes matched',
            noMatchesSub: 'Check our custom AI Chef creations below, designed specifically for your ingredients!'
        },
        hi: {
            voiceIdle: 'आवाज से इनपुट',
            voiceListening: 'सुन रहा है...',
            voiceCaptured: 'आवाज दर्ज हो गई!',
            match: 'मैच',
            ready: 'मौजूद',
            missing: 'आवश्यक',
            allReady: 'सभी सामग्री रसोई में उपलब्ध है!',
            cookDish: 'रेसिपी देखें',
            addMissing: 'बाकी सामग्री जोड़ें',
            addedMissingToast: (n) => `शॉपिंग लिस्ट में ${n} आवश्यक सामग्री जोड़ी गई!`,
            flavorProfile: 'स्वाद विवरण:',
            chefHack: 'शेफ का खास नुस्खा:',
            prepSteps: 'बनाने के आसान चरण:',
            readAloud: 'बोलकर सुनाएं',
            reading: 'सुनाया जा रहा है...',
            addToPlan: 'मील प्लान में जोड़ें',
            dishesReady: (n) => `${n} रेसिपीज तैयार या लगभग तैयार`,
            noMatches: 'डेटाबेस में कोई हूबहू रेसिपी नहीं मिली',
            noMatchesSub: 'नीचे दी गई एआई शेफ की विशेष रचनाएं देखें, जो आपकी सामग्री के अनुसार बनाई गई हैं!'
        },
        gu: {
            voiceIdle: 'અવાજ ઇનપુટ',
            voiceListening: 'સાંભળી રહ્યું છે...',
            voiceCaptured: 'અવાજ રેકોર્ડ થઈ ગયો!',
            match: 'મેળ',
            ready: 'હાજર',
            missing: 'બાકી',
            allReady: 'બધી સામગ્રી રસોડામાં હાજર છે!',
            cookDish: 'વાનગી બનાવો',
            addMissing: 'ખૂટતી વસ્તુ ઉમેરો',
            addedMissingToast: (n) => `ખરીદી યાદીમાં ${n} ખૂટતી વસ્તુઓ ઉમેરી દીધી!`,
            flavorProfile: 'સ્વાદની વિશેષતા:',
            chefHack: 'શેફની ખાસ ટિપ:',
            prepSteps: 'બનાવવાની સરળ રીત:',
            readAloud: 'બોલીને સંભળાવો',
            reading: 'સંભળાવી રહ્યું છે...',
            addToPlan: 'ભોજન પ્લાનમાં ઉમેરો',
            dishesReady: (n) => `${n} વાનગીઓ તૈયાર અથવા લગભગ તૈયાર`,
            noMatches: 'કોઈ ચોક્કસ સંગ્રહિત વાનગી મેળ ખાતી નથી',
            noMatchesSub: 'નીચે આપેલી એઆઈ શેફની ખાસ બનાવટો જુઓ, જે તમારી હાજર સામગ્રીમાંથી જ બનાવી શકાય છે!'
        }
    };

    const dict = i18n[currentLang] || i18n.en;

    // Preset Chip Click
    presetChips.forEach(chip => {
        chip.addEventListener('click', () => {
            promptInput.value = chip.getAttribute('data-prompt');
            form.dispatchEvent(new Event('submit'));
        });
    });

    // Voice Recognition with Multi-language Speech Recognition
    if (voiceBtn && ('webkitSpeechRecognition' in window || 'SpeechRecognition' in window)) {
        const SpeechRec = window.SpeechRecognition || window.webkitSpeechRecognition;
        const recognition = new SpeechRec();
        recognition.continuous = false;

        // Auto language mapping
        if (currentLang === 'gu') {
            recognition.lang = 'gu-IN';
        } else if (currentLang === 'hi') {
            recognition.lang = 'hi-IN';
        } else {
            recognition.lang = 'en-IN';
        }

        let isListening = false;

        voiceBtn.addEventListener('click', () => {
            if (isListening) {
                recognition.stop();
            } else {
                try {
                    recognition.start();
                    isListening = true;
                    voiceBtn.classList.add('listening');
                    voiceStatus.textContent = dict.voiceListening;
                } catch (err) {
                    isListening = false;
                }
            }
        });

        recognition.onresult = (event) => {
            const transcript = event.results[0][0].transcript;
            promptInput.value = promptInput.value ? `${promptInput.value}, ${transcript}` : transcript;
            isListening = false;
            voiceBtn.classList.remove('listening');
            voiceStatus.textContent = dict.voiceIdle;
            if (window.showToast) window.showToast(dict.voiceCaptured, 'success');
        };

        recognition.onerror = () => {
            isListening = false;
            voiceBtn.classList.remove('listening');
            voiceStatus.textContent = dict.voiceIdle;
        };

        recognition.onend = () => {
            isListening = false;
            voiceBtn.classList.remove('listening');
            voiceStatus.textContent = dict.voiceIdle;
        };
    } else if (voiceBtn) {
        voiceBtn.style.display = 'none';
    }

    // Form Submission
    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const prompt = promptInput.value.trim();
        if (!prompt) {
            alert(currentLang === 'gu' ? 'àª•à«ƒàªªàª¾ àª•àª°à«€ àªœàª£àª¾àªµà«‹ àª¤àª®àª¾àª°à«€ àªªàª¾àª¸à«‡ àª•àªˆ àª¸àª¾àª®àª—à«àª°à«€ àª›à«‡.' : (currentLang === 'hi' ? 'à¤•à¥ƒà¤ªà¤¯à¤¾ à¤¬à¤¤à¤¾à¤à¤‚ à¤•à¤¿ à¤†à¤ªà¤•à¥‡ à¤ªà¤¾à¤¸ à¤•à¥à¤¯à¤¾ à¤¸à¤¾à¤®à¤—à¥à¤°à¥€ à¤¹à¥ˆà¥¤' : 'Please tell the AI Chef what ingredients or items you have.'));
            return;
        }

        const diet = document.querySelector('input[name="aiDiet"]:checked')?.value || 'all';

        loadingState.style.display = 'block';
        resultsContainer.style.display = 'none';
        loadingState.scrollIntoView({ behavior: 'smooth' });

        try {
            const res = await fetch('ajax/ai-chef.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ prompt, diet, lang: currentLang })
            });

            const data = await res.json();
            loadingState.style.display = 'none';

            if (!data.success) {
                alert(data.error || 'Failed to generate recommendations.');
                return;
            }

            renderResults(data);
            resultsContainer.style.display = 'block';
            resultsContainer.scrollIntoView({ behavior: 'smooth' });
        } catch (err) {
            loadingState.style.display = 'none';
            alert('Connection error. Please try again.');
        }
    });

    function renderResults(data) {
        // 1. Detected Ingredients Pills
        detectedPills.innerHTML = '';
        const items = data.extracted_ingredients || [];
        if (items.length > 0) {
            items.forEach(ing => {
                const span = document.createElement('span');
                span.className = 'badge badge-primary';
                span.style.textTransform = 'capitalize';
                span.textContent = ing;
                detectedPills.appendChild(span);
            });
        } else {
            detectedPills.innerHTML = '<span style="color:var(--text-muted); font-size:0.85rem;">General pantry mix</span>';
        }

        // 2. Catalog Matches
        catalogGrid.innerHTML = '';
        const matches = data.catalog_matches || [];
        catalogCount.textContent = dict.dishesReady(matches.length);

        if (matches.length === 0) {
            catalogGrid.innerHTML = `
                <div style="grid-column: 1 / -1; background: #fff; padding: 36px; border-radius: var(--radius); border: 1px solid var(--border-light); text-align: center;">
                    <div style="font-size: 1.5rem; margin-bottom: 8px; color: var(--text-muted);">&#9679;</div>
                    <h3 style="font-size: 1.15rem; margin-bottom: 6px;">${dict.noMatches}</h3>
                    <p style="color: var(--text-muted); font-size: 0.9rem;">${dict.noMatchesSub}</p>
                </div>
            `;
        } else {
            matches.forEach(r => {
                const card = document.createElement('article');
                card.className = 'recipe-card';
                card.innerHTML = `
                    <div class="recipe-card-media">
                        <span class="recipe-badge" style="background: rgba(46, 125, 50, 0.9); color: #fff; font-weight: 700;">
                            ${r.match_percentage}% ${dict.match}
                        </span>
                        <a href="recipe.php?slug=${r.slug}">
                            <img src="${r.image}" alt="${escapeHtml(r.title)}" class="recipe-card-img" loading="lazy">
                        </a>
                    </div>
                    <div class="recipe-card-body">
                        <div class="recipe-card-category">${escapeHtml(r.category)}</div>
                        <h3 class="recipe-title"><a href="recipe.php?slug=${r.slug}">${escapeHtml(r.title)}</a></h3>
                        
                        <div style="margin: 10px 0; font-size: 0.82rem;">
                            <div style="color: #2E7D32; font-weight: 600; margin-bottom: 4px;">
                                ${dict.ready}: ${r.matched_ingredients.join(', ')}
                            </div>
                            ${r.missing_ingredients.length > 0 ? `
                                <div style="color: var(--text-muted);">
                                    ${dict.missing}: ${r.missing_ingredients.join(', ')}
                                </div>
                            ` : `<div style="color: #1B5E20; font-weight: 700;">${dict.allReady}</div>`}
                        </div>

                        <div style="display: flex; gap: 8px; margin-top: auto; padding-top: 12px; border-top: 1px solid rgba(78, 52, 46, 0.08);">
                            <a href="recipe.php?slug=${r.slug}" class="btn btn-primary btn-sm" style="flex: 1; text-align: center;">
                                ${dict.cookDish}
                            </a>
                            ${r.missing_ingredients.length > 0 ? `
                                <button type="button" class="btn btn-secondary btn-sm add-missing-btn" data-missing='${JSON.stringify(r.missing_ingredients)}' title="Add missing to grocery list">
                                    ${dict.addMissing}
                                </button>
                            ` : ''}
                        </div>
                    </div>
                `;

                // Add missing ingredients to shopping list
                const missingBtn = card.querySelector('.add-missing-btn');
                if (missingBtn) {
                    missingBtn.addEventListener('click', () => {
                        const missing = JSON.parse(missingBtn.getAttribute('data-missing') || '[]');
                        if (missing.length > 0) {
                            const stored = JSON.parse(localStorage.getItem('Bitebook_shopping_list') || '[]');
                            missing.forEach(m => {
                                if (!stored.some(i => i.name.toLowerCase() === m.toLowerCase())) {
                                    stored.push({ id: Date.now() + Math.random().toString(36).substr(2, 5), name: m, checked: false });
                                }
                            });
                            localStorage.setItem('Bitebook_shopping_list', JSON.stringify(stored));
                            if (window.showToast) window.showToast(dict.addedMissingToast(missing.length), 'success');
                        }
                    });
                }

                catalogGrid.appendChild(card);
            });
        }

        // 3. AI Chef Custom Creations
        creationsGrid.innerHTML = '';
        const creations = data.ai_creations || [];

        creations.forEach((dish, idx) => {
            const card = document.createElement('div');
            card.className = 'ai-creation-card';
            card.innerHTML = `
                <div class="ai-creation-header">
                    <div>
                        <span class="ai-creation-badge">Special #${idx + 1} &bull; ${dish.difficulty}</span>
                        <h3 class="ai-creation-title">${escapeHtml(dish.title)}</h3>
                    </div>
                    <span class="ai-creation-time">${dish.time}</span>
                </div>

                <p class="ai-creation-tagline">${escapeHtml(dish.tagline)}</p>

                <div class="ai-flavor-note">
                    <strong>${dict.flavorProfile}</strong> ${escapeHtml(dish.flavor)}
                </div>

                <div class="ai-hack-box"><strong>${dict.chefHack}</strong> ${escapeHtml(dish.hack)}
                </div>

                <div style="margin-top: 18px;">
                    <div style="font-size: 0.82rem; font-weight: 700; color: var(--text-muted); text-transform: uppercase; margin-bottom: 8px;">
                        ${dict.prepSteps}
                    </div>
                    <ol class="ai-steps-list">
                        ${dish.steps.map(step => `<li>${escapeHtml(step)}</li>`).join('')}
                    </ol>
                </div>

                <div class="ai-creation-footer">
                    <button type="button" class="btn btn-secondary btn-sm ai-read-btn">
                        ${dict.readAloud}
                    </button>
                    <a href="meal-planner.php" class="btn btn-primary btn-sm" style="margin-left: auto;">
                        ${dict.addToPlan}
                    </a>
                </div>
            `;

            // Speech read aloud for AI creation
            const readBtn = card.querySelector('.ai-read-btn');
            if (readBtn && 'speechSynthesis' in window) {
                readBtn.addEventListener('click', () => {
                    window.speechSynthesis.cancel();
                    const fullText = `${dish.title}. ${dish.tagline}. 1: ${dish.steps[0]}. 2: ${dish.steps[1]}. 3: ${dish.steps[2] || ''}.`;
                    const utterance = new SpeechSynthesisUtterance(fullText);
                    utterance.rate = 0.95;
                    
                    if (currentLang === 'gu') {
                        utterance.lang = 'gu-IN';
                    } else if (currentLang === 'hi') {
                        utterance.lang = 'hi-IN';
                    } else {
                        utterance.lang = 'en-IN';
                    }

                    window.speechSynthesis.speak(utterance);
                    readBtn.textContent = dict.reading;
                    utterance.onend = () => { readBtn.textContent = dict.readAloud; };
                });
            }

            creationsGrid.appendChild(card);
        });
    }

    if (sharePlanBtn) {
        sharePlanBtn.addEventListener('click', () => {
            window.location.href = 'meal-planner.php';
        });
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
});

