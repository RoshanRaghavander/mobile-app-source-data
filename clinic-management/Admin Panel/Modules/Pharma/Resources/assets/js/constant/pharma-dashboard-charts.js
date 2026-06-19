(function (window, document, $) {
    "use strict";

    // Configuration will be provided via window.pharmaDashboardConfig
    const config = window.pharmaDashboardConfig || {};

    // Initialize instances on window if not already present
    window.revenueInstance = window.revenueInstance || null;
    window.medicineUsageChartInstance = window.medicineUsageChartInstance || null;
    window.earningsChartInstance = window.earningsChartInstance || null;
    window.stockChartInstance = window.stockChartInstance || null;

    /**
     * Helper to format currency
     */
    function formatCurrency(value, currency, locale) {
        return new Intl.NumberFormat(locale || 'en-US', {
            style: 'currency',
            currency: currency || 'USD'
        }).format(value);
    }

    /**
     * Revenue Chart
     */
    window.revanue_chart = function (type, startDate, endDate) {
        if (typeof window.ApexCharts === 'undefined') {
            console.warn('ApexCharts not defined yet, retrying in 100ms...');
            setTimeout(() => window.revanue_chart(type, startDate, endDate), 100);
            return;
        }

        const url = config.routes.revenue_chart_data + '/' + type;
        const revenueTranslations = config.translations.revenue || {};

        $.ajax({
            url: url,
            method: "GET",
            data: {
                start_date: startDate,
                end_date: endDate
            },
            beforeSend: function () {
                $("#total-revenue-loading-spinner").removeClass('d-none');
            },
            success: function (response) {
                $("#total-revenue-loading-spinner").addClass('d-none');

                const currentLabel = $(".revenue-label").text().trim();
                const expectedLabels = Object.values(revenueTranslations);
                if (revenueTranslations[type] && !expectedLabels.includes(currentLabel)) {
                    $(".revenue-label").text(revenueTranslations[type]);
                }

                if ($('#total-revenue').length) {
                    const variableColors = (typeof IQUtils !== 'undefined') ? IQUtils.getVariableColor() : { primary: '#4f46e5', info: '#08B1BA' };
                    const colors = [variableColors.primary, variableColors.info];

                    let monthlyTotals = [];
                    let category = [];

                    if (type === 'Year') {
                        monthlyTotals = response.data.year_chart_data;
                        category = response.data.month_names;
                    } else if (type === 'Month') {
                        monthlyTotals = response.data.month_chart_data;
                        category = response.data.weekNames;
                    } else if (type === 'Week') {
                        monthlyTotals = response.data.week_chart_data;
                        category = response.data.dayNames;
                    } else if (type === 'Free') {
                        monthlyTotals = response.data.custom_chart_data;
                        category = response.data.custom_categories;
                    }

                    const options = {
                        series: [{
                            name: config.translations.total_revenue || "Total Revenue",
                            data: monthlyTotals
                        }],
                        chart: {
                            fontFamily: '"Inter", sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji"',
                            height: 300,
                            type: 'area',
                            toolbar: { show: false },
                            sparkline: { enabled: false },
                        },
                        colors: colors,
                        dataLabels: { enabled: false },
                        stroke: { curve: 'smooth', width: 3 },
                        yaxis: {
                            show: true,
                            labels: {
                                show: true,
                                style: { colors: "#8A92A6" },
                                offsetX: -15,
                                formatter: function (value) {
                                    return formatCurrency(value, config.currency, config.locale);
                                }
                            },
                        },
                        legend: { show: false },
                        xaxis: {
                            labels: { minHeight: 22, maxHeight: 22, show: true },
                            lines: { show: false },
                            categories: category
                        },
                        grid: {
                            show: true,
                            borderColor: 'var(--bs-body-bg)',
                            strokeDashArray: 0,
                            position: 'back',
                            xaxis: { lines: { show: true } },
                            yaxis: { lines: { show: true } },
                        },
                        fill: { type: 'solid', opacity: 0 },
                        tooltip: {
                            enabled: true,
                            y: {
                                formatter: function (value) {
                                    return formatCurrency(value, config.currency, config.locale);
                                }
                            }
                        },
                    };

                    if (window.revenueInstance) {
                        window.revenueInstance.destroy();
                        window.revenueInstance = null;
                    }

                    window.revenueInstance = new window.ApexCharts(document.querySelector("#total-revenue"), options);
                    window.revenueInstance.render();
                }
            },
            error: function (error) {
                $("#total-revenue-loading-spinner").addClass('d-none');
                console.error('Revenue Chart Error:', error);
            }
        });
    };

    /**
     * Medicine Usage Chart
     */
    window.loadMedicineUsageChart = function (startDate = null, endDate = null, type = 'Year') {
        if (typeof window.ApexCharts === 'undefined') {
            console.warn('ApexCharts not defined yet, retrying medicine usage...');
            setTimeout(() => window.loadMedicineUsageChart(startDate, endDate, type), 100);
            return;
        }

        $.ajax({
            url: config.routes.medicine_usage_chart,
            method: "GET",
            data: {
                start_date: startDate,
                end_date: endDate,
                type: type
            },
            success: function (response) {
                $("#meidcine-user-loading-spinner").addClass('d-none');
                const data = response.data;
                const categories = response.categories;

                const options = {
                    series: data,
                    chart: {
                        type: 'bar',
                        height: 300,
                        stacked: true,
                        toolbar: { show: false },
                    },
                    plotOptions: {
                        bar: {
                            horizontal: false,
                            borderRadius: 4,
                            columnWidth: '50%',
                            dataLabels: { position: 'center' }
                        },
                    },
                    dataLabels: { enabled: false },
                    xaxis: {
                        categories: categories,
                        labels: { style: { fontSize: '12px', colors: '#8e8da4' } }
                    },
                    yaxis: {
                        labels: {
                            formatter: (val) => {
                                if (val >= 1000) return (val / 1000).toFixed(0) + 'k';
                                return parseInt(val);
                            },
                            style: { fontSize: '12px', colors: '#8e8da4' }
                        },
                        tickAmount: 4
                    },
                    legend: {
                        position: 'bottom',
                        horizontalAlign: 'center',
                        floating: false,
                        fontSize: '12px',
                        markers: { width: 12, height: 12, radius: 2 },
                        itemMargin: { horizontal: 15 }
                    },
                    fill: { opacity: 0.9 },
                    tooltip: {
                        y: { formatter: (val) => `${val.toLocaleString()} ${config.translations.unit || 'uses'}` },
                        style: { fontSize: '12px' }
                    },
                    colors: ['#FF6B7A', '#FFB4B4', '#E8C4C4'],
                    grid: {
                        borderColor: '#f1f1f1',
                        strokeDashArray: 3,
                        xaxis: { lines: { show: false } },
                        yaxis: { lines: { show: true } }
                    }
                };

                if (window.medicineUsageChartInstance) {
                    window.medicineUsageChartInstance.updateOptions(options);
                } else {
                    const el = document.querySelector("#medicine-usage-chart");
                    if (el) {
                        window.medicineUsageChartInstance = new window.ApexCharts(el, options);
                        window.medicineUsageChartInstance.render();
                    }
                }
            },
            error: function (xhr, status, error) {
                $('#meidcine-user-loading-spinner').addClass('d-none');
                console.error('Medicine Usage Error:', error);
            }
        });
    };

    window.setChartRange = function (range) {
        var dateRangeValue = $('#revenuedateRangeInput').val() || '';

        if (dateRangeValue != '') {
            var dates = dateRangeValue.split(" - ");
            var startDate = dates[0];
            var endDate = dates[1];

            if (startDate && endDate) {
                window.loadMedicineUsageChart(startDate, endDate, 'Free');
            }
        } else {
            window.loadMedicineUsageChart(null, null, range);
        }
    };

    /**
     * Earnings Chart
     */
    window.loadEarningsChart = function (startDate = null, endDate = null, type = 'Year') {
        if (typeof window.ApexCharts === 'undefined') {
            console.warn('ApexCharts not defined yet, retrying earnings...');
            setTimeout(() => window.loadEarningsChart(startDate, endDate, type), 100);
            return;
        }

        $.ajax({
            url: config.routes.earnings_chart,
            method: "GET",
            data: {
                start_date: startDate,
                end_date: endDate,
                type: type
            },
            beforeSend: function () {
                $('#earning-loading-spinner').removeClass('d-none');
            },
            success: function (response) {
                $('#earning-loading-spinner').addClass('d-none');
                if (response.status) {
                    const data = response.data || [];
                    const categories = response.categories || [];
                    const totalEarnings = response.total_earnings || 0;
                    const currencySymbol = response.currency_symbol || config.currency_symbol || '$';

                    if ($('#totalEarningDisplay').length) {
                        $('#totalEarningDisplay').text(currencySymbol + parseFloat(totalEarnings || 0)
                            .toLocaleString('en-IN', {
                                minimumFractionDigits: 2,
                                maximumFractionDigits: 2
                            }));
                    }

                    const options = {
                        series: [{
                            name: config.translations.earnings || 'Earnings',
                            data: data
                        }],
                        chart: {
                            type: 'bar',
                            height: 320,
                            toolbar: { show: false },
                            background: 'transparent'
                        },
                        plotOptions: {
                            bar: {
                                borderRadius: 4,
                                columnWidth: '45%',
                                dataLabels: { position: 'top' }
                            }
                        },
                        colors: ['#8b5cf6'],
                        dataLabels: { enabled: false },
                        stroke: { show: true, width: 0, colors: ['transparent'] },
                        xaxis: {
                            categories: categories,
                            axisBorder: { show: false },
                            axisTicks: { show: false },
                            labels: { style: { colors: '#6b7280', fontSize: '12px' } }
                        },
                        yaxis: {
                            min: 0,
                            forceNiceScale: true,
                            labels: {
                                formatter: function (value) {
                                    return currencySymbol + parseFloat(value).toLocaleString('en-IN', {
                                        minimumFractionDigits: 2,
                                        maximumFractionDigits: 2
                                    });
                                },
                                style: { colors: '#6b7280', fontSize: '12px' }
                            }
                        },
                        fill: { opacity: 1, colors: ['#8b5cf6'] },
                        tooltip: {
                            y: {
                                formatter: function (val) {
                                    return currencySymbol + val.toLocaleString('en-IN', { minimumFractionDigits: 2 });
                                }
                            },
                            marker: { show: false }
                        },
                        grid: {
                            borderColor: '#f3f4f6',
                            strokeDashArray: 3,
                            xaxis: { lines: { show: false } },
                            yaxis: { lines: { show: true } }
                        }
                    };

                    const chartElement = document.querySelector("#earnings-chart");
                    if (chartElement) {
                        if (window.earningsChartInstance) {
                            window.earningsChartInstance.destroy();
                            window.earningsChartInstance = null;
                        }

                        window.earningsChartInstance = new window.ApexCharts(chartElement, options);
                        window.earningsChartInstance.render();
                    }
                }
            },
            error: function (xhr, status, error) {
                $('#earning-loading-spinner').addClass('d-none');
                console.error('Earnings Chart Error:', error);
            }
        });
    };

    window.setEarningsChartRange = function (range) {
        var dateRangeValue = $('#revenuedateRangeInput').val() || '';
        if (dateRangeValue != '') {
            var dates = dateRangeValue.split(" - ");
            var startDate = dates[0];
            var endDate = dates[1];

            if (startDate && endDate) {
                window.loadEarningsChart(startDate, endDate, 'Free');
            }
        } else {
            window.loadEarningsChart(null, null, range);
        }
    };

    /**
     * Stock Chart
     */
    window.initStockChart = function (seriesData) {
        if (typeof window.ApexCharts === 'undefined') {
            console.warn('ApexCharts not defined yet, retrying stock chart...');
            setTimeout(() => window.initStockChart(seriesData), 100);
            return;
        }

        const options = {
            series: seriesData,
            chart: {
                type: 'donut',
                height: 280,
                width: 280,
                animations: {
                    enabled: true,
                    easing: 'easeinout',
                    speed: 800,
                }
            },
            colors: ['#4f46e5', '#8b5cf6', '#c7d2fe'],
            plotOptions: { pie: { donut: { size: '75%', background: 'transparent' } } },
            dataLabels: { enabled: false },
            legend: { show: false },
            tooltip: {
                enabled: true,
                custom: function ({ series, seriesIndex }) {
                    const labels = [
                        config.translations.in_stock || 'In Stock',
                        config.translations.low_stock || 'Low Stock',
                        config.translations.expired || 'Expired'
                    ];
                    const value = series[seriesIndex];
                    const percentage = ((value / series.reduce((a, b) => a + b, 0)) * 100).toFixed(1);

                    return `
                        <div style="padding: 8px 12px; background: white; border-radius: 6px; box-shadow: 0 2px 8px rgba(0,0,0,0.15);">
                            <div style="font-weight: 600; color: #2c3e50; margin-bottom: 4px;">${labels[seriesIndex]}</div>
                            <div style="color: #7f8c8d; font-size: 13px;">${value} items (${percentage}%)</div>
                        </div>
                    `;
                }
            },
            stroke: { show: false },
        };

        const el = document.querySelector("#stockChart");
        if (el) {
            window.stockChartInstance = new window.ApexCharts(el, options);
            window.stockChartInstance.render();

            const total = seriesData.reduce((sum, value) => sum + value, 0);
            const totalNumEl = document.querySelector('.total-number');
            if (totalNumEl) totalNumEl.textContent = total;
        }
    };

    // DOM Ready logic
    $(function () {
        const dateInput = document.getElementById('revenuedateRangeInput');
        const submitBtn = document.getElementById('submitBtn');
        const form = document.getElementById('dateRangeForm');

        function isValidDateRange(dateRange) {
            const datePattern = /^\d{4}-\d{2}-\d{2} to \d{4}-\d{2}-\d{2}$/;
            return datePattern.test(dateRange.trim());
        }

        function toggleSubmitButton() {
            if (dateInput && submitBtn) {
                if (isValidDateRange(dateInput.value)) {
                    submitBtn.removeAttribute('disabled');
                } else {
                    submitBtn.setAttribute('disabled', 'disabled');
                }
            }
        }

        if (dateInput) {
            dateInput.addEventListener('input', toggleSubmitButton);
            toggleSubmitButton();
        }

        if (form) {
            form.addEventListener('submit', function (event) {
                event.preventDefault();
                if (isValidDateRange(dateInput.value)) {
                    const encodedDateRange = encodeURIComponent(dateInput.value);
                    const formAction = config.routes.dashboard_daterange + '/' + encodedDateRange;
                    window.location.href = formAction;
                }
            });
        }

        // Initialize Revenue Chart logic
        var dateRangeValue = $('#revenuedateRangeInput').val();
        if (dateRangeValue && dateRangeValue != '') {
            var dates = dateRangeValue.split(" - ");
            var startDate = dates[0];
            var endDate = dates[1];
            if (startDate != null && endDate != null) {
                window.revanue_chart('Free', startDate, endDate);
                $('#refreshRevenuechart').removeClass('d-none');
                $('#date_range').addClass('d-none');
            }
        } else {
            window.revanue_chart('Year');
            $('#refreshRevenuechart').addClass('d-none');
            $('#date_range').removeClass('d-none');
        }

        $('#refreshRevenuechart').on('click', function (e) {
            e.preventDefault();
            $('#revenuedateRangeInput').val('');
            $('#submitBtn').attr('disabled', 'disabled');
            window.revanue_chart('Year');
            $('#date_range').removeClass('d-none');
            $(this).addClass('d-none');
        });

        // Dropdown Handlers
        $(document).on('click', '.revenue-dropdown-item', function (e) {
            e.preventDefault();
            const type = $(this).data('type');
            const label = $(this).text().trim();
            if (!type) return;
            $('.revenue-label').text(label);
            $('#revenuedateRangeInput').val('');
            $('#submitBtn').attr('disabled', true);
            $('#refreshRevenuechart').addClass('d-none');
            $('#date_range').removeClass('d-none');
            window.revanue_chart(type);
        });

        $(document).on('click', '.medicine-usage-dropdown-item', function (e) {
            e.preventDefault();
            const selected = $(this).data('type');
            const label = $(this).text().trim();
            if (!selected) return;
            $('.medicine-usage-label').text(label);
            window.setChartRange(selected);
        });

        $(document).on('click', '.earnings-dropdown-item', function (e) {
            e.preventDefault();
            const selected = $(this).data('type');
            const label = $(this).text().trim();
            if (!selected) return;
            $('.earnings-label').text(label);
            window.setEarningsChartRange(selected);
        });

        // Initialize other charts
        window.setChartRange('Year');

        setTimeout(function () {
            if (document.querySelector("#earnings-chart")) {
                window.setEarningsChartRange('Year');
            }
        }, 100);

        if (config.stockData) {
            window.initStockChart(config.stockData);
        }

        // Flatpickr
        if (typeof flatpickr !== 'undefined') {
            flatpickr('.dashboard-date-range', { mode: "range" });
        }

        // Scrollbar
        (function waitForScrollbar() {
            if (typeof Scrollbar !== 'undefined' && Scrollbar.init) {
                const el = document.querySelector('.letest-prescription');
                if (el) {
                    Scrollbar.init(el, { continuousScrolling: false, alwaysShowTracks: false });
                }
            } else {
                setTimeout(waitForScrollbar, 50);
            }
        })();
    });

})(window, document, jQuery);
