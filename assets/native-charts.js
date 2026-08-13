(function (global) {
  'use strict';

  const NS = 'http://www.w3.org/2000/svg';

  function svgElement(name, attributes) {
    const node = document.createElementNS(NS, name);
    Object.keys(attributes || {}).forEach(function (key) {
      node.setAttribute(key, String(attributes[key]));
    });
    return node;
  }

  function htmlElement(name, className, text) {
    const node = document.createElement(name);
    if (className) node.className = className;
    if (text !== undefined && text !== null) node.textContent = String(text);
    return node;
  }

  function safeNumber(value) {
    const number = Number(value);
    return Number.isFinite(number) && number > 0 ? number : 0;
  }

  function normalizedRows(rows) {
    return (Array.isArray(rows) ? rows : []).map(function (row) {
      return [String((row && row[0]) || 'Unlabelled'), safeNumber(row && row[1])];
    });
  }

  function clear(element) {
    while (element && element.firstChild) element.removeChild(element.firstChild);
  }

  function showEmpty(element, message) {
    clear(element);
    const empty = htmlElement('div', 'argent-chart-empty', message || 'No chart data is available.');
    element.appendChild(empty);
  }

  function polar(cx, cy, radius, angleDegrees) {
    const radians = (angleDegrees - 90) * Math.PI / 180;
    return {
      x: cx + radius * Math.cos(radians),
      y: cy + radius * Math.sin(radians)
    };
  }

  function arcPath(cx, cy, radius, startAngle, endAngle) {
    const start = polar(cx, cy, radius, endAngle);
    const end = polar(cx, cy, radius, startAngle);
    const largeArc = endAngle - startAngle <= 180 ? 0 : 1;
    return ['M', start.x, start.y, 'A', radius, radius, 0, largeArc, 0, end.x, end.y].join(' ');
  }

  function renderDonut(element, rows, options) {
    if (!element) return false;
    options = options || {};
    const data = normalizedRows(rows).filter(function (row) { return row[1] > 0; });
    const total = data.reduce(function (sum, row) { return sum + row[1]; }, 0);
    if (!total) {
      showEmpty(element, options.emptyMessage || 'No chart data is available.');
      return false;
    }

    clear(element);
    const colors = Array.isArray(options.colors) && options.colors.length
      ? options.colors
      : ['#2563eb', '#0891b2', '#7c3aed', '#16a34a', '#f59e0b', '#dc2626'];

    const shell = htmlElement('div', 'argent-donut-shell');
    const visual = htmlElement('div', 'argent-donut-visual');
    const svg = svgElement('svg', {
      viewBox: '0 0 300 300',
      role: 'img',
      'aria-label': options.ariaLabel || 'Donut chart'
    });
    svg.classList.add('argent-donut-svg');

    const shadow = svgElement('circle', { cx: 150, cy: 154, r: 94, fill: 'none', stroke: '#0f172a', 'stroke-opacity': '.10', 'stroke-width': 38 });
    svg.appendChild(shadow);

    let angle = Number.isFinite(Number(options.startAngle)) ? Number(options.startAngle) : -30;
    data.forEach(function (row, index) {
      const sweep = row[1] / total * 360;
      const segment = sweep >= 359.99
        ? svgElement('circle', {
            cx: 150, cy: 150, r: 94, fill: 'none',
            stroke: colors[index % colors.length], 'stroke-width': 38, tabindex: 0
          })
        : svgElement('path', {
            d: arcPath(150, 150, 94, angle, angle + Math.max(0.01, sweep)),
            fill: 'none',
            stroke: colors[index % colors.length],
            'stroke-width': 38,
            'stroke-linecap': 'round',
            tabindex: 0
          });
      const title = svgElement('title');
      title.textContent = row[0] + ': ' + row[1] + ' (' + Math.round(row[1] / total * 100) + '%)';
      segment.appendChild(title);
      svg.appendChild(segment);
      angle += sweep;
    });

    const centerValue = svgElement('text', { x: 150, y: 145, 'text-anchor': 'middle', class: 'argent-donut-total' });
    centerValue.textContent = String(total);
    const centerLabel = svgElement('text', { x: 150, y: 169, 'text-anchor': 'middle', class: 'argent-donut-label' });
    centerLabel.textContent = options.centerLabel || 'Total';
    svg.append(centerValue, centerLabel);
    visual.appendChild(svg);
    shell.appendChild(visual);

    if (options.showLegend !== false) {
      const legend = htmlElement('div', 'argent-chart-legend');
      data.forEach(function (row, index) {
        const item = htmlElement('div', 'argent-chart-legend-item');
        const dot = htmlElement('span', 'argent-chart-legend-dot');
        dot.style.backgroundColor = colors[index % colors.length];
        const copy = htmlElement('span', 'argent-chart-legend-copy');
        const label = htmlElement('span', 'argent-chart-legend-label', row[0]);
        const value = htmlElement('strong', 'argent-chart-legend-value', row[1] + ' · ' + Math.round(row[1] / total * 100) + '%');
        copy.append(label, value);
        item.append(dot, copy);
        legend.appendChild(item);
      });
      shell.appendChild(legend);
    }

    element.appendChild(shell);
    return true;
  }

  function renderLine(element, tableRows, options) {
    if (!element) return false;
    options = options || {};
    const rows = Array.isArray(tableRows) ? tableRows : [];
    if (rows.length < 2 || !Array.isArray(rows[0]) || rows[0].length < 2) {
      showEmpty(element, options.emptyMessage || 'No trend data is available.');
      return false;
    }

    const headers = rows[0].slice(1).map(String);
    const points = rows.slice(1).map(function (row) {
      return {
        label: String(row[0] || ''),
        values: headers.map(function (_, index) { return safeNumber(row[index + 1]); })
      };
    });
    const maxValue = Math.max(1, ...points.flatMap(function (point) { return point.values; }));
    const hasData = points.some(function (point) { return point.values.some(function (value) { return value > 0; }); });
    if (!hasData) {
      showEmpty(element, options.emptyMessage || 'No trend data is available.');
      return false;
    }

    clear(element);
    const colors = Array.isArray(options.colors) && options.colors.length
      ? options.colors
      : ['#2563eb', '#7c3aed', '#0891b2', '#16a34a'];
    const width = Math.max(720, points.length * 74);
    const height = 320;
    const margin = { top: 22, right: 24, bottom: 70, left: 52 };
    const plotWidth = width - margin.left - margin.right;
    const plotHeight = height - margin.top - margin.bottom;
    const svg = svgElement('svg', {
      viewBox: '0 0 ' + width + ' ' + height,
      role: 'img',
      'aria-label': options.ariaLabel || 'Line chart'
    });
    svg.classList.add('argent-line-svg');

    const ySteps = 4;
    for (let step = 0; step <= ySteps; step++) {
      const ratio = step / ySteps;
      const y = margin.top + plotHeight - ratio * plotHeight;
      const value = Math.round(maxValue * ratio);
      const grid = svgElement('line', { x1: margin.left, x2: width - margin.right, y1: y, y2: y, class: 'argent-chart-grid' });
      const label = svgElement('text', { x: margin.left - 10, y: y + 4, 'text-anchor': 'end', class: 'argent-axis-label' });
      label.textContent = String(value);
      svg.append(grid, label);
    }

    const xStep = points.length > 1 ? plotWidth / (points.length - 1) : 0;
    points.forEach(function (point, index) {
      const x = margin.left + index * xStep;
      const tick = svgElement('line', { x1: x, x2: x, y1: margin.top + plotHeight, y2: margin.top + plotHeight + 6, class: 'argent-axis-tick' });
      const label = svgElement('text', { x: x, y: height - 42, 'text-anchor': 'end', transform: 'rotate(-35 ' + x + ' ' + (height - 42) + ')', class: 'argent-axis-label' });
      label.textContent = point.label;
      svg.append(tick, label);
    });

    headers.forEach(function (header, seriesIndex) {
      const coordinates = points.map(function (point, index) {
        const x = margin.left + index * xStep;
        const y = margin.top + plotHeight - (point.values[seriesIndex] / maxValue) * plotHeight;
        return [x, y];
      });
      const d = coordinates.map(function (coordinate, index) {
        return (index === 0 ? 'M ' : 'L ') + coordinate[0] + ' ' + coordinate[1];
      }).join(' ');
      const path = svgElement('path', { d: d, fill: 'none', stroke: colors[seriesIndex % colors.length], 'stroke-width': 3, 'stroke-linecap': 'round', 'stroke-linejoin': 'round' });
      svg.appendChild(path);

      coordinates.forEach(function (coordinate, pointIndex) {
        const circle = svgElement('circle', { cx: coordinate[0], cy: coordinate[1], r: 4, fill: colors[seriesIndex % colors.length], tabindex: 0 });
        const title = svgElement('title');
        title.textContent = points[pointIndex].label + ' — ' + header + ': ' + points[pointIndex].values[seriesIndex];
        circle.appendChild(title);
        svg.appendChild(circle);
      });
    });

    const scroll = htmlElement('div', 'argent-line-scroll');
    scroll.appendChild(svg);
    const legend = htmlElement('div', 'argent-line-legend');
    headers.forEach(function (header, index) {
      const item = htmlElement('span', 'argent-line-legend-item');
      const dot = htmlElement('span', 'argent-chart-legend-dot');
      dot.style.backgroundColor = colors[index % colors.length];
      item.append(dot, document.createTextNode(header));
      legend.appendChild(item);
    });
    element.append(scroll, legend);
    return true;
  }

  global.ArgentCharts = Object.freeze({
    renderDonut: renderDonut,
    renderLine: renderLine,
    showEmpty: showEmpty
  });
})(window);
