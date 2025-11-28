// Simple date range picker with presets and dual calendar
// Requires flatpickr (https://flatpickr.js.org/) and optionally moment.js for formatting

document.addEventListener('DOMContentLoaded', function () {
    const rangeInputs = document.querySelectorAll('.date-range-input');
    rangeInputs.forEach(function(input) {
        flatpickr(input, {
            mode: 'range',
            dateFormat: 'Y-m-d',
            allowInput: true,
            onClose: function(selectedDates, dateStr, instance) {
                if (selectedDates.length === 2) {
                    input.form.submit();
                }
            },
            locale: {
                rangeSeparator: ' to '
            }
        });
    });
    // Preset buttons
    document.querySelectorAll('.preset-range').forEach(function(btn) {
        btn.addEventListener('click', function() {
            const range = btn.dataset.range;
            let start, end;
            const today = new Date();
            if (range === 'today') {
                start = end = today;
            } else if (range === 'yesterday') {
                start = end = new Date(today.getFullYear(), today.getMonth(), today.getDate() - 1);
            } else if (range === 'this_week') {
                const day = today.getDay() || 7;
                start = new Date(today.getFullYear(), today.getMonth(), today.getDate() - day + 1);
                end = today;
            } else if (range === 'this_month') {
                start = new Date(today.getFullYear(), today.getMonth(), 1);
                end = today;
            } else if (range === 'last_month') {
                start = new Date(today.getFullYear(), today.getMonth() - 1, 1);
                end = new Date(today.getFullYear(), today.getMonth(), 0);
            }
            if (start && end) {
                const s = start.toISOString().slice(0,10);
                const e = end.toISOString().slice(0,10);
                rangeInputs.forEach(function(input) {
                    input._flatpickr.setDate([s, e], true);
                });
            }
        });
    });
});
