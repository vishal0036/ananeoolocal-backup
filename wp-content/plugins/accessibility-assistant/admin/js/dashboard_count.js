/*** chart js start */
let myBarChart;
let myLineChart;

Object.defineProperty(String.prototype, 'capitalize', {
    value: function () {
        return this.charAt(0).toUpperCase() + this.slice(1);
    },
    enumerable: false
});

const convertToLabel = (eventName) => {
    return eventName.replace(/aacc_/i, '').replace(/_/g, ' ').capitalize();
};

const getEventNames = () => ([
    'aacc_keyboard_nav',
    'aacc_cursor',
    'aacc_desaturate',
    'aacc_contrast',
    'aacc_light_contrast',
    'aacc_dark_contrast',
    'aacc_bigger_text',
    'aacc_highlight_links',
    'aacc_word_spacing',
    'aacc_letter_spacing',
    'aacc_line_height',
    'aacc_alignment',
    'aacc_image_hide',
    'aacc_video_hide',
    'aacc_text_speech',
    'aacc_high_saturation',
    'aacc_low_saturation',
    'aacc_readable_fonts',
    'aacc_reading_mask',
    'aacc_highlight_titles',
    'aacc_text_magnifier',
    'aacc_image_alt_tooltip',
    'stop_animation',
    'aacc_text_colors',
    'aacc_title_colors',
    'aacc_background_colors',
    'aacc_mute_sounds',
    'aacc_gif_hide',
    'aacc_read_mode',
    'aacc_useful_links',
    'aacc_highlight_hover',
    'aacc_highlight_focus',
    'aacc_bigblack_cursor',
    'aacc_profile_settings',
    'aacc_voicecommands',
    'aacc_talk_and_type',
    'aacc_virtual_keyboard',
    'aacc_stop_animation',
    'aacc_left_alignment',
    'aacc_right_alignment',
    'aacc_reading_guide',
    'aacc_invert_colors',
    'aacc_dark_contrast',
    'aacc_right_contrast',
    'aacc_filter_content'
]);

const setTextById = (id, value) => {
    const element = document.getElementById(id);
    if (element) {
        element.innerText = value;
    }
};

const loadMostFeaturesUsed = (eventNames, data) => {
    const topFeaturesList = document.getElementById('topFeaturesList');
    if (!topFeaturesList || !data || !Array.isArray(data.totalCounts)) {
        return;
    }

    const filteredItems = data.totalCounts.filter(
        (entry) => Number(entry.total_count) > 0 && eventNames.includes(entry.event_name)
    );
    const sortedItems = filteredItems.sort((a, b) => Number(b.total_count) - Number(a.total_count));
    const top5Items = sortedItems.slice(0, 5);

    topFeaturesList.innerHTML = '';

    if (top5Items.length === 0) {
        const listItem = document.createElement('li');
        listItem.className = 'list-group-item card-text';
        listItem.appendChild(document.createTextNode(dashboardScript.nodataFound));
        topFeaturesList.appendChild(listItem);
        return;
    }

    top5Items.forEach((item) => {
        const outerDiv = document.createElement('div');
        outerDiv.classList.add('ada-cc-count');

        const innerDiv = document.createElement('div');
        innerDiv.classList.add('ada-cc-innercount');

        const textDiv = document.createElement('div');
        textDiv.classList.add('ada-cc-text');

        const textName = document.createElement('p');
        textName.classList.add('ada-cc-textname');
        textName.textContent = convertToLabel(item.event_name);
        textDiv.appendChild(textName);

        const numberDiv = document.createElement('div');
        numberDiv.classList.add('ada-cc-number');

        const countNum = document.createElement('p');
        countNum.classList.add('ada-cc-countnum');
        countNum.textContent = item.total_count;
        numberDiv.appendChild(countNum);

        innerDiv.appendChild(textDiv);
        innerDiv.appendChild(numberDiv);
        outerDiv.appendChild(innerDiv);
        topFeaturesList.appendChild(outerDiv);
    });
};

function renderChart(labels, widgetOpenData, totalCountsArray) {
    const chartCanvas = document.getElementById('myLineChart');
    if (!chartCanvas) {
        return;
    }

    const ctxLine = chartCanvas.getContext('2d');
    if (!ctxLine) {
        return;
    }

    if (myLineChart) {
        myLineChart.destroy();
    }

    const hasNoData = widgetOpenData.every((count) => Number(count) === 0) &&
        totalCountsArray.every((count) => Number(count) === 0);

    if (hasNoData) {
        chartCanvas.style.display = 'none';
        let noDataMessage = document.getElementById('noDataMessage');
        if (!noDataMessage) {
            noDataMessage = document.createElement('div');
            noDataMessage.id = 'noDataMessage';
            noDataMessage.className = 'no-data-message';
            noDataMessage.innerHTML = dashboardScript.noGraphDatamessage;
            chartCanvas.parentNode.appendChild(noDataMessage);
        }
        noDataMessage.style.display = 'block';
        return;
    }

    const noDataMessage = document.getElementById('noDataMessage');
    if (noDataMessage) {
        noDataMessage.style.display = 'none';
    }

    chartCanvas.style.display = 'block';

    myLineChart = new Chart(ctxLine, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [
                {
                    label: dashboardScript.widgetOpens,
                    data: widgetOpenData,
                    borderColor: '#683996',
                    borderWidth: 2,
                    lineTension: 0,
                    fill: false
                },
                {
                    label: dashboardScript.eventsClicked,
                    data: totalCountsArray,
                    borderColor: '#D85FAB',
                    borderWidth: 2,
                    lineTension: 0,
                    fill: false
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                xAxes: [{
                    display: true,
                    ticks: {
                        beginAtZero: true,
                        autoSkip: labels.length > 30,
                    }
                }],
                yAxes: [{
                    display: true,
                    ticks: {
                        beginAtZero: true,
                    }
                }]
            },
            plugins: {
                datalabels: {
                    display: false,
                },
            }
        },
        plugins: {
            legend: {
                position: 'bottom',
            }
        },
        onResize: function () {
            if (myLineChart) {
                myLineChart.resize();
            }
        },
    });
}

function getDataAnalysis(requestData, callback) {
    // Strict mode: if shopId isn't available, do not call remote APIs.
    if (!dashboardScript || !dashboardScript.shopId) {
        return;
    }
    fetch(dashboardScript.assistantUrl + '/v1/dashboard', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(requestData),
    })
        .then(response => response.json())
        .then(data => {
            const safeData = data && typeof data === 'object' ? data : {};
            const dataRows = Array.isArray(safeData.data) ? safeData.data : [];
            const totalCounts = Array.isArray(safeData.totalCounts) ? safeData.totalCounts : [];
            const totalClickCounts = Array.isArray(safeData.totalClickCounts) ? safeData.totalClickCounts : [];

            const updateTag = document.querySelector('#updateTag');
            if (updateTag && safeData.scriptUpdate) {
                updateTag.style.display = 'flex';
            }

            const groupedData = {};
            dataRows.forEach(entry => {
                const key = entry.date + entry.event_name;
                if (!groupedData[key]) {
                    groupedData[key] = {
                        date: entry.date,
                        event_name: entry.event_name,
                        total_count: 0,
                    };
                }
                groupedData[key].total_count += Number(entry.total_count) || 0;
            });

            const labels = generateDateLabels(requestData.start_date, requestData.end_date);
            const widgetOpenData = labels.map((date) => {
                const widgetOpenEntry = groupedData[date + 'aacc_widget_open'];
                return widgetOpenEntry ? Number(widgetOpenEntry.total_count) : 0;
            });

            const eventNames = getEventNames();
            eventNames.forEach(eventName => {
                const camelCaseEventName = eventName.replace(/_(\w)/g, (match, p1) => p1.toUpperCase());
                const variableId = `total${camelCaseEventName.charAt(0).toUpperCase()}${camelCaseEventName.slice(1)}`;
                const eventDataEntry = totalCounts.find(item => item.event_name === eventName);
                setTextById(variableId, eventDataEntry ? eventDataEntry.total_count : '0');
            });

            const totalEventsClicks = totalClickCounts.reduce((total, entry) => {
                return total + (parseInt(entry.total_count, 10) || 0);
            }, 0);

            const totalCountMap = Object.fromEntries(
                totalClickCounts.map(entry => [entry.date, Number(entry.total_count) || 0])
            );
            const totalCountsArray = labels.map(date => totalCountMap[date] || 0);

            renderChart(labels, widgetOpenData, totalCountsArray);

            const totalCount = widgetOpenData.reduce((sum, value) => sum + Number(value || 0), 0) + totalEventsClicks;
            setTextById('totalCount', totalCount);
            setTextById('totalWidgetOpen', widgetOpenData.reduce((sum, value) => sum + Number(value || 0), 0));
            setTextById('totalEventsClick', totalEventsClicks);

            loadMostFeaturesUsed(eventNames, safeData);

            if (callback && typeof callback === 'function') {
                callback();
            }
        })
        .catch(error => console.error('Error:', error));
}

function generateDateLabels(startDate, endDate) {
    const start = moment(startDate);
    const end = moment(endDate);
    const datesArray = [];

    if (!start.isValid() || !end.isValid()) {
        return datesArray;
    }

    let currentDate = start.clone();
    while (currentDate.isSameOrBefore(end)) {
        datesArray.push(currentDate.format('YYYY-MM-DD'));
        currentDate.add(1, 'day');
    }
    return datesArray;
}

function requestRangeData(startDate, endDate) {
    getDataAnalysis({
        start_date: startDate,
        end_date: endDate,
        shopid: dashboardScript.shopId
    });
}

function getPresetRange(rangeValue) {
    switch (rangeValue) {
        case '30d':
            return { start: moment().subtract(29, 'days'), end: moment() };
        case 'this_month':
            return { start: moment().startOf('month'), end: moment().endOf('month') };
        case 'last_month':
            return {
                start: moment().subtract(1, 'month').startOf('month'),
                end: moment().subtract(1, 'month').endOf('month')
            };
        case '7d':
        default:
            return { start: moment().subtract(6, 'days'), end: moment() };
    }
}

jQuery(function () {
    const $rangeControl = jQuery('#accessibility_usage_insights_rangeSelector');
    const $dateRanges = jQuery('.reportrange').not('.cc-aa-user-admin-none');

    if ($rangeControl.length) {
        const runFromSelect = () => {
            const selectedRange = $rangeControl.val() || '7d';
            const range = getPresetRange(selectedRange);
            requestRangeData(range.start, range.end);
        };

        $rangeControl.on('change', runFromSelect);
        runFromSelect();
        return;
    }

    if ($dateRanges.length && typeof jQuery.fn.daterangepicker === 'function') {
        const defaultRange = getPresetRange('7d');
        const start = defaultRange.start;
        const end = defaultRange.end;

        $dateRanges.each(function () {
            const $this = jQuery(this);
            function cb(startDate, endDate) {
                $this.find('span').html(startDate.format('MMMM D, YYYY') + ' - ' + endDate.format('MMMM D, YYYY'));
                requestRangeData(startDate, endDate);
            }

            $this.daterangepicker({
                startDate: start,
                endDate: end,
                maxDate: end,
                opens: 'left',
                ranges: {
                    [dashboardScript.lastsevenDays]: [moment().subtract(6, 'days'), moment()],
                    [dashboardScript.lastthirtyDays]: [moment().subtract(29, 'days'), moment()],
                    [dashboardScript.thismonth]: [moment().startOf('month'), moment().endOf('month')],
                    [dashboardScript.lastmonth]: [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
                }
            }, cb);

            cb(start, end);
        });
        return;
    }

    const fallbackRange = getPresetRange('7d');
    requestRangeData(fallbackRange.start, fallbackRange.end);
});

/** chart js end */
function manRedirectURL() {
    const loader = document.getElementsByClassName('loader')[0];
    if (loader) {
        loader.style.display = 'flex';
    }

    const redirecturl = dashboardScript.planlisting;
    setTimeout(function () {
        window.location.href = redirecturl;
    }, 500);
}
