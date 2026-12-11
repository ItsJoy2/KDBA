<script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/browser/overlayscrollbars.browser.es6.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<script src="{{ asset('assets/js/adminlte.js') }}"></script>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.5.1/dist/chart.umd.min.js"></script>

<script src="{{ asset('js/dashboard.js') }}"></script>


<script>

    document.addEventListener('DOMContentLoaded', () => {

        // Local date/time formatting
        document.querySelectorAll('[data-local]').forEach(el => {
            const date = new Date(el.dataset.local);

            if (isNaN(date.getTime())) return;

            const format = el.dataset.format || 'datetime';

            const options = {
                date: {
                    day: '2-digit',
                    month: 'short',
                    year: 'numeric'
                },
                time: {
                    hour: '2-digit',
                    minute: '2-digit',
                    hour12: true
                },
                datetime: {
                    day: '2-digit',
                    month: 'short',
                    year: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit',
                    hour12: true
                }
            };

            el.textContent = new Intl.DateTimeFormat(
                navigator.language,
                options[format] || options.datetime
            ).format(date);
        });

        // Flatpickr initialization
        document.querySelectorAll('.date-format').forEach(input => {

            // Prevent duplicate initialization
            if (input._flatpickr) return;

            flatpickr(input, {
                dateFormat: 'd-m-Y',
                allowInput: true,
                monthSelectorType: 'static',

                onReady: function (selectedDates, dateStr, instance) {

                    const currentMonthElement =
                        instance.monthNav.querySelector('.cur-month');

                    if (!currentMonthElement) return;

                    const wrapper = document.createElement('div');
                    wrapper.className = 'custom-month-wrapper';

                    const button = document.createElement('button');
                    button.type = 'button';
                    button.className = 'custom-month-toggle';
                    button.setAttribute('aria-expanded', 'false');

                    const dropdown = document.createElement('div');
                    dropdown.className = 'custom-month-dropdown';

                    function updateMonth() {
                        const month = instance.currentMonth;

                        button.textContent =
                            instance.l10n.months.longhand[month];

                        dropdown.querySelectorAll('.custom-month-option')
                            .forEach((option, index) => {
                                option.classList.toggle(
                                    'active',
                                    index === month
                                );
                            });
                    }

                    // Create scrollable month options
                    instance.l10n.months.longhand.forEach((month, index) => {

                        const option = document.createElement('button');

                        option.type = 'button';
                        option.className = 'custom-month-option';
                        option.textContent = month;

                        option.addEventListener('click', event => {
                            event.preventDefault();
                            event.stopPropagation();

                            instance.changeMonth(
                                index - instance.currentMonth
                            );

                            updateMonth();

                            dropdown.classList.remove('show');
                            button.setAttribute('aria-expanded', 'false');
                        });

                        dropdown.appendChild(option);
                    });

                    // Open/close dropdown
                    button.addEventListener('click', event => {
                        event.preventDefault();
                        event.stopPropagation();

                        const isOpen = dropdown.classList.toggle('show');

                        button.setAttribute(
                            'aria-expanded',
                            String(isOpen)
                        );

                        if (isOpen) {
                            const selectedOption =
                                dropdown.querySelector('.custom-month-option.active');

                            selectedOption?.scrollIntoView({
                                block: 'nearest'
                            });
                        }
                    });

                    dropdown.addEventListener('click', event => {
                        event.stopPropagation();
                    });

                    // Hide Flatpickr's original month text
                    currentMonthElement.style.display = 'none';

                    wrapper.append(button, dropdown);

                    currentMonthElement.insertAdjacentElement(
                        'afterend',
                        wrapper
                    );

                    // Update label when using previous/next arrows
                    instance.config.onMonthChange.push(updateMonth);
                    instance.config.onYearChange.push(updateMonth);

                    updateMonth();

                    // Close dropdown on outside click
                    document.addEventListener('click', event => {
                        if (!wrapper.contains(event.target)) {
                            dropdown.classList.remove('show');
                            button.setAttribute('aria-expanded', 'false');
                        }
                    });
                }
            });
        });
    });

</script>