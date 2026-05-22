function InitReservation(excludedRanges) {
    // 1. Normalisation des dates en objets Date JS (pour éviter tout bug de format)
    const ranges = (excludedRanges || []).map(range => {
        const start = new Date(range.from || range.start || range.date_debut);
        const end = new Date(range.to || range.end || range.date_fin);
        // On remet les heures à 00:00:00 pour une comparaison stricte des jours
        start.setHours(0, 0, 0, 0);
        end.setHours(0, 0, 0, 0);
        return { from: start, to: end };
    }).filter(r => !isNaN(r.from) && !isNaN(r.to));

    // 🔥 2. Fonction qui vérifie chaque jour affiché sur le calendrier
    const isDateDisabled = function(date) {
        const checkDate = new Date(date);
        checkDate.setHours(0, 0, 0, 0);

        // Retourne true si la date est dans une des plages exclues
        return ranges.some(range => checkDate >= range.from && checkDate <= range.to);
    };

    // ⚙️ 3. Configuration partagée
    const sharedConfig = {
        locale: "fr",
        dateFormat: "d/m/Y",
        minDate: "today",
        disableMobile: true,
        // 🛑 On passe la fonction : Flatpickr va l'exécuter sur CHAQUE jour de l'UI
        disable: [isDateDisabled]
    };

    // 🔚 Picker de date de fin
    const endPicker = flatpickr("#End-date-picker", sharedConfig);

    // 🔽 Picker de date de début
    const startPicker = flatpickr("#Start-date-picker", {
        ...sharedConfig,
        onChange: function(selectedDates) {
            if (selectedDates.length > 0) {
                endPicker.set('minDate', selectedDates[0]);

                if (endPicker.selectedDates.length > 0 &&
                    endPicker.selectedDates[0] < selectedDates[0]) {
                    endPicker.clear();
                }
            } else {
                endPicker.set('minDate', 'today');
            }
        }
    });
}

if (typeof window !== "undefined") {
    window.InitReservation = InitReservation;
}
