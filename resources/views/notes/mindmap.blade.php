
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}"
      dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ __('messages.ai_mind_map') }} | Mindora AI</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px;
            min-height: 100vh;
            font-family: 'Segoe UI', Arial, sans-serif;
            color: #303858;
            background: linear-gradient(135deg, #f5f3ff, #eef2ff, #f0f9ff);
        }

        .container {
            max-width: 1600px;
            margin: auto;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            gap: 15px;
            flex-wrap: wrap;
        }

        .brand {
            font-size: 24px;
            font-weight: 800;
            background: linear-gradient(90deg, #6558d3, #8b5cf6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .back-button {
            padding: 12px 20px;
            border-radius: 12px;
            background: white;
            color: #6558d3;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(70,60,150,.07);
            transition: .3s;
        }

        .back-button:hover {
            transform: translateY(-2px);
            background: #f5f3ff;
        }

        .hero {
            margin-bottom: 25px;
        }

        .eyebrow {
            color: #8175d8;
            font-size: 11px;
            letter-spacing: 3px;
            font-weight: 800;
        }

        h1 {
            font-size: 36px;
            margin: 10px 0;
            color: #303858;
        }

        .gradient {
            background: linear-gradient(90deg, #6558d3, #8b5cf6, #6366f1);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .subtitle {
            color: #7b82a0;
            margin-bottom: 18px;
            overflow-wrap: anywhere;
        }

        .status {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 15px;
            border-radius: 30px;
            color: #6558d3;
            background: #ede9fe;
            border: 1px solid #ddd6fe;
            font-size: 11px;
            letter-spacing: 1px;
            font-weight: 700;
        }

        .status-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #10b981;
            box-shadow: 0 0 8px #10b981;
        }

        .map-card {
            padding: 1px;
            border-radius: 22px;
            background: linear-gradient(135deg, #a78bfa, #818cf8, #c4b5fd);
            box-shadow: 0 10px 35px rgba(101,88,211,.12);
        }

        .map-inner {
            background: white;
            border-radius: 21px;
            overflow: hidden;
        }

        .map-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            padding: 22px 25px;
            border-bottom: 1px solid #eeedfa;
        }

        .map-title {
            color: #6558d3;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 1.5px;
        }

        .map-hint {
            color: #9299b2;
            font-size: 11px;
        }

        .map-area {
            position: relative;
            height: 75vh;
            min-height: 550px;
            overflow: hidden;
            background-color: #fafaff;
            background-image:
                radial-gradient(#ddd9f5 0.8px, transparent 0.8px);
            background-size: 24px 24px;
        }

        #mindmap {
            width: 100%;
            height: 100%;
            display: block;
            cursor: grab;
            touch-action: none;
        }

        #mindmap:active {
            cursor: grabbing;
        }

        .node-card {
            stroke-width: 1.5;
            transition: filter .2s;
        }

        .node-group {
            cursor: pointer;
        }

        .node-group:hover .node-card {
            stroke-width: 2.5;
            filter: url(#strongGlow);
        }

        .node-text {
            fill: #39415f;
            font-size: 14px;
            font-weight: 600;
            pointer-events: none;
        }

        .node-root {
            fill: url(#rootGradient);
            stroke: #8b7cf6;
            stroke-width: 2;
        }

        .node-root-text {
            fill: white;
            font-size: 17px;
            font-weight: 800;
        }

        .branch-link {
            fill: none;
            stroke-width: 2.5;
            opacity: .85;
        }

        .footer {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            padding: 20px 5px;
            color: #9299b2;
            font-size: 11px;
        }

        .footer strong {
            color: #6558d3;
        }

        .error-message {
            padding: 25px;
            color: #dc2626;
            text-align: center;
        }

        @media(max-width: 600px) {
            body {
                padding: 15px;
            }

            h1 {
                font-size: 27px;
            }

            .map-area {
                height: 65vh;
                min-height: 450px;
            }

            .map-header {
                padding: 17px;
            }

            .map-hint {
                line-height: 1.6;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="topbar">
        <div class="brand">Mindora AI</div>

        @include('partials.language-switcher')

        <a href="{{ route('notes.show', $note->id) }}"
           class="back-button">
            ← {{ __('messages.back_to_note') }}
        </a>
    </div>

    <section class="hero">

        <div class="eyebrow">
            {{ __('messages.intelligent_learning') }}
        </div>

        <h1>
            🧠 <span class="gradient">{{ __('messages.ai_mind_map') }}</span>
        </h1>

        <p class="subtitle">{{ $note->title }}</p>

        <div class="status">
            <span class="status-dot"></span>
            {{ __('messages.visualization_ready') }}
        </div>

    </section>

    <section class="map-card">

        <div class="map-inner">

            <div class="map-header">
                <div class="map-title">
                    ✦ {{ __('messages.knowledge_visualization') }}
                </div>

                <div class="map-hint">
                    {{ __('messages.mindmap_instructions') }}
                </div>
            </div>

            <div class="map-area">

                <svg id="mindmap">
                    <defs>

                        <linearGradient id="rootGradient"
                            x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" stop-color="#6558d3"/>
                            <stop offset="100%" stop-color="#8b5cf6"/>
                        </linearGradient>

                        <filter id="softGlow"
                            x="-50%" y="-50%" width="200%" height="200%">
                            <feGaussianBlur stdDeviation="3"
                                result="blur"/>
                            <feMerge>
                                <feMergeNode in="blur"/>
                                <feMergeNode in="SourceGraphic"/>
                            </feMerge>
                        </filter>

                        <filter id="strongGlow"
                            x="-70%" y="-70%" width="240%" height="240%">
                            <feGaussianBlur stdDeviation="5"
                                result="blur"/>
                            <feMerge>
                                <feMergeNode in="blur"/>
                                <feMergeNode in="SourceGraphic"/>
                            </feMerge>
                        </filter>

                    </defs>

                    <g id="map-content"></g>
                </svg>

            </div>

        </div>

    </section>

    <footer class="footer">
        <span>{{ __('messages.powered_by') }} <strong>MINDORA AI</strong></span>
        <span>{{ __('messages.tagline') }}</span>
    </footer>

</div>


<script type="module">

    import * as d3 from 'https://cdn.jsdelivr.net/npm/d3@7/+esm';

    import { Transformer } from
        'https://cdn.jsdelivr.net/npm/markmap-lib@0.17.2/+esm';

    const markdown = @json($mindMap);

    const errorMessage = @json(__('messages.mindmap_error'));

    const svg = d3.select('#mindmap');
    const content = d3.select('#map-content');

    const colors = [
        '#6558d3',
        '#818cf8',
        '#0d9488',
        '#db6a9a',
        '#d97706',
        '#3b82f6',
        '#9333ea'
    ];

    function cleanText(value) {
        const element = document.createElement('div');
        element.innerHTML = value || '';
        return element.textContent.trim();
    }

    function wrapText(text, maxCharacters) {
        const words = text.split(/\s+/);
        const lines = [];
        let line = '';

        words.forEach(word => {
            const test = line ? line + ' ' + word : word;

            if (test.length > maxCharacters && line) {
                lines.push(line);
                line = word;
            } else {
                line = test;
            }
        });

        if (line) lines.push(line);

        return lines;
    }

    function drawNode(group, node, color, isRoot = false) {

        const label = cleanText(node.data.content) || 'Topic';
        const lines = wrapText(label, 25);

        const width = isRoot ? 280 : 230;
        const height = Math.max(58, lines.length * 19 + 28);

        const nodeGroup = group.append('g')
            .attr('class', 'node-group')
            .attr('transform', `translate(${node.x},${node.y})`);

        nodeGroup.append('rect')
            .attr('class', isRoot ? 'node-card node-root' : 'node-card')
            .attr('x', -width / 2)
            .attr('y', -height / 2)
            .attr('width', width)
            .attr('height', height)
            .attr('rx', isRoot ? 25 : 16)
            .attr('fill', isRoot ? null : color + '20')
            .attr('stroke', isRoot ? null : color)
            .attr('filter', 'url(#softGlow)');

        const text = nodeGroup.append('text')
            .attr('class', isRoot ? 'node-root-text' : 'node-text')
            .attr('text-anchor', 'middle');

        const startY = -((lines.length - 1) * 19) / 2;

        lines.forEach((line, index) => {
            text.append('tspan')
                .attr('x', 0)
                .attr('y', startY + index * 19 + 5)
                .text(line);
        });

        return nodeGroup;
    }

    function drawMap() {

        const transformer = new Transformer();
        const result = transformer.transform(markdown);
        const rootData = result.root;

        const rootChildren = rootData.children || [];

        if (!rootChildren.length) {
            throw new Error('No mind map branches found.');
        }

        const branches = rootChildren.map((child, index) => ({
            child,
            index,
            side: index % 2 === 0 ? 1 : -1,
            color: colors[index % colors.length]
        }));

        const layouts = branches.map(branch => {

            const hierarchy = d3.hierarchy(branch.child);

            const layout = d3.tree()
                .nodeSize([135, 340]);

            layout(hierarchy);

            let minY = Infinity;
            let maxY = -Infinity;

            hierarchy.each(node => {
                minY = Math.min(minY, node.x);
                maxY = Math.max(maxY, node.x);
            });

            return {
                ...branch,
                hierarchy,
                minY,
                maxY,
                height: maxY - minY
            };
        });

        [1, -1].forEach(side => {

            const sideLayouts = layouts.filter(item => item.side === side);

            const totalHeight = sideLayouts.reduce(
                (sum, item) => sum + item.height + 100,
                0
            );

            let cursor = -totalHeight / 2;

            sideLayouts.forEach(item => {

                const offset = cursor - item.minY;

                item.hierarchy.each(node => {

                    node.screenX = side * (300 + node.y);
                    node.screenY = node.x + offset;
                });

                cursor += item.height + 100;
            });
        });

        const allNodes = [];
        const allLinks = [];

        layouts.forEach(branch => {

            branch.hierarchy.each(node => {
                node.branchColor = branch.color;
                allNodes.push(node);
            });

            branch.hierarchy.links().forEach(link => {

                allLinks.push({
                    source: {
                        x: link.source.screenX,
                        y: link.source.screenY
                    },
                    target: {
                        x: link.target.screenX,
                        y: link.target.screenY
                    },
                    color: branch.color
                });
            });

            allLinks.push({
                source: { x: 0, y: 0 },
                target: {
                    x: branch.hierarchy.screenX,
                    y: branch.hierarchy.screenY
                },
                color: branch.color
            });
        });

        const xs = [0, ...allNodes.map(node => node.screenX)];
        const ys = [0, ...allNodes.map(node => node.screenY)];

        const minX = Math.min(...xs) - 200;
        const maxX = Math.max(...xs) + 200;
        const minY = Math.min(...ys) - 150;
        const maxY = Math.max(...ys) + 150;

        const width = maxX - minX;
        const height = maxY - minY;

        svg.attr('viewBox', `${minX} ${minY} ${width} ${height}`)
           .attr('preserveAspectRatio', 'xMidYMid meet');

        const linkGenerator = d3.linkHorizontal()
            .x(d => d.x)
            .y(d => d.y);

        content.selectAll('.branch-link')
            .data(allLinks)
            .enter()
            .append('path')
            .attr('class', 'branch-link')
            .attr('stroke', item => item.color)
            .attr('stroke-width', 2.5)
            .attr('stroke-linecap', 'round')
            .attr('opacity', 0.85)
            .attr('filter', 'url(#softGlow)')
            .attr('d', item => {

                const direction = Math.sign(
                    item.target.x - item.source.x
                );

                const isMainBranch =
                    Math.abs(item.source.x) < 1;

                const sourceOffset = isMainBranch ? 140 : 115;
                const targetOffset = 115;

                const source = {
                    x: item.source.x + direction * sourceOffset,
                    y: item.source.y
                };

                const target = {
                    x: item.target.x - direction * targetOffset,
                    y: item.target.y
                };

                return linkGenerator({
                    source,
                    target
                });
            });

        drawNode(content, {
            data: rootData,
            x: 0,
            y: 0
        }, '#6558d3', true);

        allNodes.forEach(node => {

            drawNode(content, {
                data: node.data,
                x: node.screenX,
                y: node.screenY
            }, node.branchColor);
        });

        const zoom = d3.zoom()
            .scaleExtent([0.15, 3])
            .on('zoom', event => {
                content.attr('transform', event.transform);
            });

        svg.call(zoom);
    }

    try {
        drawMap();
    } catch (error) {

        console.error(error);

        document.querySelector('.map-area').innerHTML =
            `<div class="error-message">${errorMessage}</div>`;
    }

</script>

</body>
</html>
