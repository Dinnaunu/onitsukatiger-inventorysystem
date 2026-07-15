(function () {
    const shell = document.querySelector('[data-shell]');
    const sidebarToggles = document.querySelectorAll('[data-sidebar-toggle]');
    const alertToggle = document.querySelector('[data-alert-toggle]');
    const alertMenu = document.querySelector('[data-alert-menu]');

    if (window.lucide) {
        window.lucide.createIcons({
            attrs: {
                'stroke-width': 1.8,
            },
        });
    }

    if (sidebarToggles.length && shell) {
        sidebarToggles.forEach((sidebarToggle) => {
            sidebarToggle.addEventListener('click', () => shell.classList.toggle('sidebar-open'));
        });
    }

    if (alertToggle && alertMenu) {
        alertToggle.addEventListener('click', () => alertMenu.classList.toggle('is-open'));
    }

    document.querySelectorAll('[data-dashboard-range]').forEach((button) => {
        button.addEventListener('click', () => {
            document.querySelectorAll('[data-dashboard-range]').forEach((item) => item.classList.remove('is-active'));
            button.classList.add('is-active');
        });
    });

    document.querySelectorAll('[data-print-page]').forEach((button) => {
        button.addEventListener('click', () => window.print());
    });

    const reportSurface = document.querySelector('[data-print-report-surface]');
    const reportFrom = document.querySelector('[data-report-from]');
    const reportTo = document.querySelector('[data-report-to]');
    const reportMonth = document.querySelector('[data-report-month]');
    const reportRange = document.querySelector('[data-report-range]');
    const reportTotalIn = document.querySelector('[data-report-total-in]');
    const reportTotalOut = document.querySelector('[data-report-total-out]');
    const reportEmpty = document.querySelector('[data-report-empty]');
    const reportRows = reportSurface ? Array.from(reportSurface.querySelectorAll('[data-report-row]')) : [];

    const formatReportDate = (value) => {
        if (!value) {
            return '';
        }

        const parts = value.split('-').map(Number);
        if (parts.length !== 3 || parts.some(Number.isNaN)) {
            return value;
        }

        return new Date(parts[0], parts[1] - 1, parts[2]).toLocaleDateString('en-US', {
            month: 'short',
            day: 'numeric',
            year: 'numeric',
        });
    };

    const syncMonthRange = () => {
        if (!reportMonth || !reportMonth.value || !reportFrom || !reportTo) {
            return;
        }

        const [year, month] = reportMonth.value.split('-').map(Number);
        if (!year || !month) {
            return;
        }

        const finalDay = String(new Date(year, month, 0).getDate()).padStart(2, '0');
        const monthValue = String(month).padStart(2, '0');
        reportFrom.value = `${year}-${monthValue}-01`;
        reportTo.value = `${year}-${monthValue}-${finalDay}`;
    };

    const updateReportRows = () => {
        if (!reportSurface) {
            return false;
        }

        syncMonthRange();

        const fromValue = reportFrom?.value || '';
        const toValue = reportTo?.value || '';
        let totalIn = 0;
        let totalOut = 0;
        let visibleCount = 0;

        reportRows.forEach((row) => {
            const rowDate = row.dataset.reportDate || '';
            const isAfterStart = !fromValue || (rowDate && rowDate >= fromValue);
            const isBeforeEnd = !toValue || (rowDate && rowDate <= toValue);
            const isVisible = isAfterStart && isBeforeEnd;
            const quantity = Number(row.dataset.reportQuantity || 0);
            const type = row.dataset.reportType || '';

            row.hidden = !isVisible;

            if (isVisible) {
                visibleCount += 1;
                if (type === 'Stock Out') {
                    totalOut += quantity;
                } else {
                    totalIn += quantity;
                }
            }
        });

        if (reportEmpty) {
            reportEmpty.style.display = visibleCount === 0 ? 'table-row' : 'none';
        }

        if (reportTotalIn) {
            reportTotalIn.textContent = totalIn.toLocaleString();
        }

        if (reportTotalOut) {
            reportTotalOut.textContent = totalOut.toLocaleString();
        }

        if (reportRange) {
            if (fromValue && toValue) {
                reportRange.textContent = `${formatReportDate(fromValue)} - ${formatReportDate(toValue)}`;
            } else if (fromValue) {
                reportRange.textContent = `From ${formatReportDate(fromValue)}`;
            } else if (toValue) {
                reportRange.textContent = `Until ${formatReportDate(toValue)}`;
            } else {
                reportRange.textContent = 'All available transactions';
            }
        }

        return true;
    };

    if (reportMonth) {
        reportMonth.addEventListener('change', syncMonthRange);
    }

    document.querySelectorAll('[data-report-clear]').forEach((button) => {
        button.addEventListener('click', () => {
            if (reportFrom) {
                reportFrom.value = '';
            }
            if (reportTo) {
                reportTo.value = '';
            }
            if (reportMonth) {
                reportMonth.value = '';
            }
            updateReportRows();
        });
    });

    document.querySelectorAll('[data-print-report]').forEach((button) => {
        button.addEventListener('click', () => {
            if (!updateReportRows()) {
                window.print();
                return;
            }

            document.body.classList.add('print-report-active');
            window.addEventListener('afterprint', () => {
                document.body.classList.remove('print-report-active');
            }, { once: true });
            window.print();
        });
    });

    document.querySelectorAll('.message').forEach((message) => {
        message.addEventListener('click', () => message.classList.add('hidden'));
        window.setTimeout(() => message.classList.add('hidden'), 5200);
    });

    document.querySelectorAll('[data-count]').forEach((node) => {
        const end = Number(node.dataset.count || 0);
        const duration = 850;
        const start = performance.now();

        const tick = (now) => {
            const progress = Math.min((now - start) / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3);
            node.textContent = Math.round(end * eased).toLocaleString();
            if (progress < 1) {
                requestAnimationFrame(tick);
            }
        };

        requestAnimationFrame(tick);
    });

    document.querySelectorAll('[data-progress]').forEach((bar) => {
        const value = Math.max(0, Math.min(100, Number(bar.dataset.progress || 0)));
        window.setTimeout(() => {
            bar.style.width = `${value}%`;
        }, 120);
    });

    document.querySelectorAll('[data-password-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const input = button.closest('.password-wrap').querySelector('input');
            input.type = input.type === 'password' ? 'text' : 'password';
            button.querySelector('i').classList.toggle('fa-eye-slash');
        });
    });

    const globalFilter = document.querySelector('[data-global-filter]');
    if (globalFilter) {
        globalFilter.addEventListener('input', (event) => {
            const query = event.target.value.toLowerCase().trim();
            document.querySelectorAll('[data-filter-row]').forEach((row) => {
                const visible = row.textContent.toLowerCase().includes(query);
                row.style.display = visible ? '' : 'none';
            });
        });
    }

    const parseJson = (node, name) => {
        try {
            return JSON.parse(node.dataset[name] || '[]');
        } catch (error) {
            return [];
        }
    };

    if (window.Chart) {
        document.querySelectorAll('[data-chart="flow"]').forEach((canvas) => {
            const labels = parseJson(canvas, 'labels');
            const inbound = parseJson(canvas, 'inbound');
            const outbound = parseJson(canvas, 'outbound');

            new Chart(canvas, {
                type: 'bar',
                data: {
                    labels,
                    datasets: [
                        {
                            type: 'bar',
                            label: 'Stock In',
                            data: inbound,
                            backgroundColor: '#A3AD16',
                            borderRadius: 8,
                        },
                        {
                            type: 'line',
                            label: 'Stock Out',
                            data: outbound,
                            borderColor: '#151611',
                            backgroundColor: 'rgba(163, 173, 22, 0.14)',
                            borderWidth: 2,
                            tension: 0.38,
                            pointBackgroundColor: '#151611',
                            pointBorderColor: '#ffffff',
                            pointBorderWidth: 2,
                            pointRadius: 3,
                        },
                    ],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { labels: { boxWidth: 10, color: '#4B5563', font: { weight: '600' } } },
                    },
                    scales: {
                        x: { grid: { display: false } },
                        y: { beginAtZero: true, grid: { color: '#ECEFDF' } },
                    },
                },
            });
        });

        document.querySelectorAll('[data-chart="category"]').forEach((canvas) => {
            const labels = parseJson(canvas, 'labels');
            const values = parseJson(canvas, 'values');

            new Chart(canvas, {
                type: 'doughnut',
                data: {
                    labels,
                    datasets: [{
                        data: values,
                        backgroundColor: ['#A3AD16', '#151611', '#C8D243', '#727A10', '#E0E6A8', '#74776C'],
                        borderColor: '#ffffff',
                        borderWidth: 3,
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '68%',
                    plugins: {
                        legend: { position: 'bottom', labels: { boxWidth: 10, color: '#4B5563', font: { weight: '600' } } },
                    },
                },
            });
        });
    }
})();
