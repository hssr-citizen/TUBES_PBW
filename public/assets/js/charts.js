(() => {
    const palette = ['#167f73', '#547db7', '#e1a04c', '#846bb5', '#d16b69', '#4c9baf', '#8c9b52'];
    const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

    function monthLabel(value) {
        const parts = String(value).split('-');
        return parts.length === 2 ? `${months[Number(parts[1]) - 1] || parts[1]} ${parts[0].slice(-2)}` : value;
    }

    function prepare(canvas) {
        const rect = canvas.getBoundingClientRect();
        const ratio = window.devicePixelRatio || 1;
        canvas.width = Math.max(1, Math.floor(rect.width * ratio));
        canvas.height = Math.max(1, Math.floor(rect.height * ratio));
        const context = canvas.getContext('2d');
        context.setTransform(ratio, 0, 0, ratio, 0, 0);
        context.clearRect(0, 0, rect.width, rect.height);
        return { context, width: rect.width, height: rect.height };
    }

    function parse(canvas) {
        try { return JSON.parse(canvas.dataset.chart || '{}'); } catch { return {}; }
    }

    function drawLine(canvas) {
        const data = parse(canvas);
        const { context: ctx, width, height } = prepare(canvas);
        const labels = data.labels || [];
        const actual = data.actual || [];
        const forecast = data.forecast || [];
        if (!labels.length) return;
        const pad = { top: 12, right: 15, bottom: 34, left: 56 };
        const plotW = width - pad.left - pad.right;
        const plotH = height - pad.top - pad.bottom;
        const values = actual.concat(forecast).filter(value => value !== null && Number.isFinite(Number(value))).map(Number);
        const max = Math.max(1, ...values) * 1.18;
        const x = index => pad.left + (labels.length < 2 ? plotW / 2 : index * plotW / (labels.length - 1));
        const y = value => pad.top + plotH - (Number(value) / max) * plotH;
        ctx.font = '10px Segoe UI, sans-serif';
        ctx.textBaseline = 'middle';
        ctx.strokeStyle = '#edf0f4';
        ctx.fillStyle = '#8a94a3';
        for (let tick = 0; tick <= 4; tick++) {
            const yy = pad.top + (plotH * tick / 4);
            ctx.beginPath(); ctx.moveTo(pad.left, yy); ctx.lineTo(width - pad.right, yy); ctx.stroke();
            const amount = max * (1 - tick / 4);
            const label = amount >= 1000000 ? `${(amount / 1000000).toFixed(1)} jt` : amount >= 1000 ? `${Math.round(amount / 1000)} rb` : Math.round(amount);
            ctx.textAlign = 'right'; ctx.fillText(label, pad.left - 8, yy);
        }
        labels.forEach((label, index) => {
            ctx.textAlign = 'center'; ctx.fillStyle = '#8791a0';
            ctx.fillText(monthLabel(label), x(index), height - 13);
        });
        const drawSeries = (series, color, dash = []) => {
            ctx.save(); ctx.strokeStyle = color; ctx.lineWidth = 2.5; ctx.setLineDash(dash); ctx.lineJoin = 'round'; ctx.lineCap = 'round';
            ctx.beginPath();
            let started = false;
            series.forEach((value, index) => {
                if (value === null || value === undefined) { started = false; return; }
                if (!started) { ctx.moveTo(x(index), y(value)); started = true; } else { ctx.lineTo(x(index), y(value)); }
            });
            ctx.stroke(); ctx.setLineDash([]);
            series.forEach((value, index) => {
                if (value === null || value === undefined) return;
                ctx.beginPath(); ctx.arc(x(index), y(value), 3.5, 0, Math.PI * 2); ctx.fillStyle = '#fff'; ctx.fill(); ctx.strokeStyle = color; ctx.lineWidth = 2; ctx.stroke();
            });
            ctx.restore();
        };
        drawSeries(actual, '#167f73');
        drawSeries(forecast, '#dfa04b', [5, 4]);
    }

    function drawDonut(canvas) {
        const data = parse(canvas);
        const { context: ctx, width, height } = prepare(canvas);
        const values = (data.values || []).map(Number);
        const total = values.reduce((sum, value) => sum + value, 0);
        if (!values.length || total <= 0) {
            ctx.fillStyle = '#98a1af'; ctx.font = '12px Segoe UI, sans-serif'; ctx.textAlign = 'center'; ctx.fillText('Belum ada penjualan pada periode ini', width / 2, height / 2); return;
        }
        const radius = Math.min(width, height) * .35;
        const cx = width / 2; const cy = height / 2;
        let angle = -Math.PI / 2;
        values.forEach((value, index) => {
            const sweep = (value / total) * Math.PI * 2;
            ctx.beginPath(); ctx.arc(cx, cy, radius, angle, angle + sweep); ctx.arc(cx, cy, radius * .58, angle + sweep, angle, true); ctx.closePath();
            ctx.fillStyle = palette[index % palette.length]; ctx.fill();
            angle += sweep;
        });
        ctx.textAlign = 'center'; ctx.textBaseline = 'middle'; ctx.fillStyle = '#7b8799'; ctx.font = '10px Segoe UI, sans-serif'; ctx.fillText('TOTAL', cx, cy - 8);
        ctx.fillStyle = '#202b3d'; ctx.font = '700 15px Segoe UI, sans-serif';
        const shortTotal = total >= 1000000 ? `${(total / 1000000).toFixed(1)} jt` : `${Math.round(total / 1000)} rb`;
        ctx.fillText(shortTotal, cx, cy + 12);
    }

    function drawBar(canvas) {
        const data = parse(canvas);
        const { context: ctx, width, height } = prepare(canvas);
        const labels = data.labels || [];
        const values = (data.values || []).map(Number);
        if (!labels.length || !values.some(value => value > 0)) {
            ctx.fillStyle = '#98a1af'; ctx.font = '12px Segoe UI, sans-serif'; ctx.textAlign = 'center'; ctx.fillText('Belum ada penjualan pada periode ini', width / 2, height / 2); return;
        }
        const pad = { top: 12, right: 25, bottom: 10, left: Math.min(155, Math.max(85, width * .38)) };
        const plotW = width - pad.left - pad.right;
        const rowH = Math.max(25, (height - pad.top - pad.bottom) / labels.length);
        const max = Math.max(...values, 1);
        ctx.font = '10px Segoe UI, sans-serif'; ctx.textBaseline = 'middle';
        labels.forEach((label, index) => {
            const cy = pad.top + index * rowH + rowH / 2;
            ctx.textAlign = 'right'; ctx.fillStyle = '#657185';
            let shortName = String(label);
            if (shortName.length > 22) shortName = `${shortName.slice(0, 21)}…`;
            ctx.fillText(shortName, pad.left - 10, cy);
            ctx.fillStyle = '#f0f2f6'; ctx.fillRect(pad.left, cy - 6, plotW, 12);
            const barW = (values[index] / max) * plotW;
            ctx.fillStyle = palette[index % palette.length];
            ctx.beginPath(); ctx.roundRect(pad.left, cy - 6, Math.max(2, barW), 12, 6); ctx.fill();
            ctx.textAlign = 'left'; ctx.fillStyle = '#647086'; ctx.fillText(String(values[index]), Math.min(pad.left + barW + 7, width - pad.right + 2), cy);
        });
    }

    function drawAll() {
        document.querySelectorAll('canvas[data-chart-type]').forEach(canvas => {
            const type = canvas.dataset.chartType;
            if (type === 'line') drawLine(canvas);
            if (type === 'donut') drawDonut(canvas);
            if (type === 'bar') drawBar(canvas);
        });
    }
    window.addEventListener('DOMContentLoaded', drawAll);
    window.addEventListener('resize', drawAll);
})();
