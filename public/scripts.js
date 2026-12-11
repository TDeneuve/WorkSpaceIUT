document.addEventListener('DOMContentLoaded', () => {
    // --- 1. Gestion du thème sombre / clair ---
    const themeToggle = document.getElementById('theme-toggle');
    if (themeToggle) {
        const updateBtn = (theme) => {
            themeToggle.textContent = theme === 'dark' ? '☀️ Clair' : '🌙 Sombre';
        };
        updateBtn(document.documentElement.getAttribute('data-bs-theme') || 'light');

        themeToggle.addEventListener('click', () => {
            const current = document.documentElement.getAttribute('data-bs-theme');
            const next = current === 'dark' ? 'light' : 'dark';
            document.documentElement.setAttribute('data-bs-theme', next);
            localStorage.setItem('theme', next);
            updateBtn(next);
        });
    }

    // --- 2. Formulaire de réservation : devis en direct, Ajax dispo et validation ---
    const formReservation = document.getElementById('form-reservation');
    if (formReservation) {
        const espaceSelect = document.getElementById('espace_id');
        const dateInput = document.getElementById('date_reservation');
        const dureeInput = document.getElementById('duree');
        const optEcran = document.getElementById('opt_ecran');
        const optCafe = document.getElementById('opt_cafe');

        const devisLocationEl = document.getElementById('devis-location');
        const devisOptionsEl = document.getElementById('devis-options');
        const devisTotalEl = document.getElementById('devis-total');
        const dispoEl = document.getElementById('dispo');
        const erreurJsEl = document.getElementById('erreur-js');

        // Calcul dynamique du devis
        function calculerDevis() {
            const selectedOption = espaceSelect.options[espaceSelect.selectedIndex];
            const tarif = parseFloat(selectedOption?.dataset?.tarif || '0');
            const duree = Math.max(0, Math.min(8, parseInt(dureeInput.value, 10) || 0));

            const coutLocation = tarif * duree;
            let coutOptions = 0;

            if (optEcran && optEcran.checked) {
                coutOptions += 5;
            }
            if (optCafe && optCafe.checked) {
                coutOptions += 3 * duree;
            }

            const total = coutLocation + coutOptions;

            if (devisLocationEl) devisLocationEl.textContent = coutLocation.toFixed(2);
            if (devisOptionsEl) devisOptionsEl.textContent = coutOptions.toFixed(2);
            if (devisTotalEl) devisTotalEl.textContent = total.toFixed(2);
        }

        // Vérification de disponibilité en Ajax
        async function verifierDisponibilite() {
            if (!dispoEl) return;

            const espaceId = espaceSelect.value;
            const date = dateInput.value;

            if (!espaceId || !date) {
                dispoEl.textContent = '';
                dispoEl.className = 'form-text mb-0';
                return;
            }

            try {
                const url = `index.php?c=Reservation&a=verifierDisponibilite&espace_id=${encodeURIComponent(espaceId)}&date_reservation=${encodeURIComponent(date)}`;
                const response = await fetch(url);
                const data = await response.json();

                if (data.erreur) {
                    dispoEl.textContent = data.erreur;
                    dispoEl.className = 'form-text mb-0 text-danger';
                } else if (data.disponible) {
                    dispoEl.textContent = '✓ Créneau disponible à cette date.';
                    dispoEl.className = 'form-text mb-0 text-success fw-semibold';
                } else {
                    dispoEl.textContent = '✕ Cet espace est déjà réservé à cette date.';
                    dispoEl.className = 'form-text mb-0 text-danger fw-semibold';
                }
            } catch (e) {
                dispoEl.textContent = '';
            }
        }

        // Écouteurs d'événements
        espaceSelect.addEventListener('change', () => {
            calculerDevis();
            verifierDisponibilite();
        });
        dateInput.addEventListener('change', verifierDisponibilite);
        dureeInput.addEventListener('input', calculerDevis);
        if (optEcran) optEcran.addEventListener('change', calculerDevis);
        if (optCafe) optCafe.addEventListener('change', calculerDevis);

        // Validation avant soumission du formulaire
        formReservation.addEventListener('submit', (e) => {
            if (!erreurJsEl) return;
            const duree = parseInt(dureeInput.value, 10);
            let message = '';

            if (!espaceSelect.value) {
                message = 'Veuillez sélectionner un espace.';
            } else if (!dateInput.value) {
                message = 'Veuillez choisir une date de réservation.';
            } else if (isNaN(duree) || duree < 1 || duree > 8) {
                message = 'La durée doit être comprise entre 1 et 8 heures.';
            }

            if (message) {
                e.preventDefault();
                erreurJsEl.textContent = message;
                erreurJsEl.classList.remove('d-none');
            } else {
                erreurJsEl.classList.add('d-none');
            }
        });

        // Initialisation au chargement de la page
        calculerDevis();
        verifierDisponibilite();
    }

    // --- 3. Annulation Ajax sur la page "Mes réservations" ---
    const corpsReservations = document.getElementById('corps-reservations');
    if (corpsReservations) {
        const infoAnnulation = document.getElementById('info-annulation');
        const aucuneReservation = document.getElementById('aucune-reservation');

        corpsReservations.addEventListener('click', async (e) => {
            const btn = e.target.closest('.bouton-annuler');
            if (!btn) return;

            const reservationId = parseInt(btn.dataset.id, 10);
            if (!reservationId) return;

            if (!confirm('Voulez-vous vraiment annuler cette réservation ?')) {
                return;
            }

            btn.disabled = true;

            try {
                const response = await fetch('index.php?c=Reservation&a=annuler', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ id: reservationId })
                });

                const data = await response.json();

                if (data.succes) {
                    const ligne = btn.closest('tr');
                    if (ligne) ligne.remove();

                    if (infoAnnulation) {
                        infoAnnulation.textContent = 'Réservation annulée avec succès.';
                        infoAnnulation.className = 'alert alert-info';
                    }

                    if (corpsReservations.children.length === 0) {
                        const tableWrapper = corpsReservations.closest('.table-responsive');
                        if (tableWrapper) tableWrapper.classList.add('d-none');
                        if (aucuneReservation) aucuneReservation.classList.remove('d-none');
                    }
                } else {
                    if (infoAnnulation) {
                        infoAnnulation.textContent = data.erreur || 'Impossible d\'annuler cette réservation.';
                        infoAnnulation.className = 'alert alert-danger';
                    }
                    btn.disabled = false;
                }
            } catch (err) {
                if (infoAnnulation) {
                    infoAnnulation.textContent = 'Erreur réseau lors de l\'annulation.';
                    infoAnnulation.className = 'alert alert-danger';
                }
                btn.disabled = false;
            }
        });
    }

const rangeInputs = document.querySelectorAll('main input[type="range"]');
    if (rangeInputs.length === 2) {
        const inputCapacite = rangeInputs[0];
        const inputBudget = rangeInputs[1];

        const labelCapacite = inputCapacite.closest('div')?.querySelector('strong, span');
        const labelBudget = inputBudget.closest('div')?.querySelector('strong, span');
        const btnReset = Array.from(document.querySelectorAll('main button')).find(
            (b) => b.textContent.trim().toLowerCase() === 'réinitialiser'
        );

        const cartesEspaces = Array.from(document.querySelectorAll('main .card')).map(
            (card) => card.closest('[class*="col"]') || card
        );

        // Récupère un éventuel message déjà présent dans la vue, ou le crée dynamiquement
        let msgAucunEspace = document.getElementById('aucun-espace');
        if (!msgAucunEspace && cartesEspaces.length > 0) {
            msgAucunEspace = document.createElement('p');
            msgAucunEspace.id = 'aucun-espace';
            msgAucunEspace.className = 'alert alert-info text-center my-4 d-none';
            msgAucunEspace.textContent = 'Aucun espace ne correspond à vos critères.';
            cartesEspaces[0].parentElement.insertAdjacentElement('afterend', msgAucunEspace);
        }

        function filtrerCatalogue() {
            const minCap = parseInt(inputCapacite.value, 10) || 1;
            const maxTarif = parseFloat(inputBudget.value) || 0;

            if (labelCapacite) labelCapacite.textContent = `${minCap} pers.`;
            if (labelBudget) labelBudget.textContent = `${maxTarif} €`;

            let nbVisibles = 0;

            cartesEspaces.forEach((col) => {
                const card = col.querySelector('.card') || col;
                let cap = parseInt(card.dataset.capacite || col.dataset.capacite || '0', 10);
                let tarif = parseFloat(card.dataset.tarif || col.dataset.tarif || '0');

                if (!cap) {
                    const matchCap = card.textContent.match(/(\d+)\s*pers/i);
                    if (matchCap) cap = parseInt(matchCap[1], 10);
                }
                if (!tarif) {
                    const matchTarif = card.textContent.match(/([\d.]+)\s*€\s*\/\s*h/i);
                    if (matchTarif) tarif = parseFloat(matchTarif[1]);
                }

                const visible = cap >= minCap && tarif <= maxTarif;
                col.classList.toggle('d-none', !visible);
                if (visible) nbVisibles++;
            });

            // Affiche le message uniquement si 0 carte n'est visible
            if (msgAucunEspace) {
                msgAucunEspace.classList.toggle('d-none', nbVisibles > 0);
            }
        }

        inputCapacite.addEventListener('input', filtrerCatalogue);
        inputBudget.addEventListener('input', filtrerCatalogue);

        if (btnReset) {
            btnReset.addEventListener('click', () => {
                inputCapacite.value = inputCapacite.min || 1;
                inputBudget.value = inputBudget.max;
                filtrerCatalogue();
            });
        }

        filtrerCatalogue();
    }
});