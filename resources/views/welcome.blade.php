<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Item Pricing & Commission Engine API</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Vazirmatn:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-base: #0B0F19;
            --bg-surface: #111827;
            --bg-surface-elevated: #1F2937;
            --bg-card: rgba(31, 41, 55, 0.7);
            --border-color: rgba(255, 255, 255, 0.08);
            --border-hover: rgba(99, 102, 241, 0.4);
            --primary: #6366F1;
            --primary-glow: rgba(99, 102, 241, 0.25);
            --secondary: #10B981;
            --accent: #F59E0B;
            --text-main: #F3F4F6;
            --text-muted: #9CA3AF;
            --radius-md: 12px;
            --radius-lg: 16px;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background-color: var(--bg-base);
            color: var(--text-main);
            min-height: 100vh;
            line-height: 1.6;
            background-image: 
                radial-gradient(circle at 15% 20%, rgba(99, 102, 241, 0.12) 0%, transparent 40%),
                radial-gradient(circle at 85% 75%, rgba(16, 185, 129, 0.08) 0%, transparent 40%);
            background-attachment: fixed;
        }

        .container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 40px 24px;
        }

        /* Header */
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid var(--border-color);
            padding-bottom: 24px;
            margin-bottom: 36px;
        }

        .logo-group {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .badge-pulse {
            width: 10px;
            height: 10px;
            background: #10B981;
            border-radius: 50%;
            box-shadow: 0 0 12px #10B981;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); }
            70% { transform: scale(1); box-shadow: 0 0 0 8px rgba(16, 185, 129, 0); }
            100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
        }

        .logo-title {
            font-size: 20px;
            font-weight: 800;
            background: linear-gradient(135deg, #FFF 0%, #A5B4FC 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .meta-badges {
            display: flex;
            gap: 10px;
        }

        .tag {
            padding: 4px 12px;
            border-radius: 9999px;
            font-size: 12px;
            font-weight: 600;
            border: 1px solid var(--border-color);
            background: rgba(255, 255, 255, 0.04);
            color: var(--text-muted);
        }

        .tag.primary {
            border-color: rgba(99, 102, 241, 0.3);
            color: #A5B4FC;
            background: rgba(99, 102, 241, 0.1);
        }

        .tag.success {
            border-color: rgba(16, 185, 129, 0.3);
            color: #6EE7B7;
            background: rgba(16, 185, 129, 0.1);
        }

        /* Hero */
        .hero {
            margin-bottom: 40px;
            text-align: left;
        }

        .hero h1 {
            font-size: 36px;
            font-weight: 800;
            line-height: 1.25;
            margin-bottom: 12px;
            letter-spacing: -0.02em;
        }

        .hero h1 span {
            background: linear-gradient(135deg, #818CF8 0%, #C084FC 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero p {
            color: var(--text-muted);
            font-size: 16px;
            max-width: 800px;
        }

        /* Grid */
        .grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 28px;
            margin-bottom: 40px;
        }

        @media (max-width: 900px) {
            .grid {
                grid-template-columns: 1fr;
            }
        }

        .card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-lg);
            padding: 24px;
            backdrop-filter: blur(12px);
            transition: all 0.2s ease;
        }

        .card:hover {
            border-color: var(--border-hover);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 18px;
        }

        .card-title {
            font-size: 17px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 18px;
            font-size: 14px;
            font-weight: 600;
            border-radius: var(--radius-md);
            cursor: pointer;
            transition: all 0.2s;
            border: none;
            outline: none;
            font-family: inherit;
        }

        .btn-primary {
            background: linear-gradient(135deg, #6366F1 0%, #4F46E5 100%);
            color: white;
            box-shadow: 0 4px 14px var(--primary-glow);
        }

        .btn-primary:hover {
            filter: brightness(1.1);
            transform: translateY(-1px);
        }

        .btn-secondary {
            background: rgba(255, 255, 255, 0.06);
            color: var(--text-main);
            border: 1px solid var(--border-color);
        }

        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.1);
        }

        /* Token banner */
        .token-box {
            background: rgba(0, 0, 0, 0.3);
            border: 1px solid var(--border-color);
            padding: 12px 16px;
            border-radius: var(--radius-md);
            font-family: 'JetBrains Mono', monospace;
            font-size: 12px;
            color: #9CA3AF;
            word-break: break-all;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }

        .token-val {
            max-height: 48px;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* Interactive Calculation Form */
        .input-group {
            margin-bottom: 16px;
        }

        .input-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 6px;
            color: var(--text-muted);
        }

        .input-field {
            width: 100%;
            background: rgba(0, 0, 0, 0.4);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-md);
            padding: 10px 14px;
            color: white;
            font-family: 'JetBrains Mono', monospace;
            font-size: 13px;
            transition: border 0.2s;
        }

        .input-field:focus {
            border-color: var(--primary);
            outline: none;
        }

        /* Live Response Box */
        .terminal {
            background: #060911;
            border: 1px solid var(--border-color);
            border-radius: var(--radius-md);
            padding: 16px;
            font-family: 'JetBrains Mono', monospace;
            font-size: 13px;
            color: #34D399;
            overflow-x: auto;
            max-height: 440px;
            white-space: pre-wrap;
        }

        /* Visual Result Cards */
        .pricing-tree {
            display: flex;
            flex-direction: column;
            gap: 16px;
            margin-top: 18px;
        }

        .pricing-tier {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-md);
            padding: 14px 18px;
            display: grid;
            grid-template-columns: 1fr 1fr 1fr 1.2fr;
            align-items: center;
            gap: 12px;
        }

        .tier-label {
            font-size: 12px;
            color: var(--text-muted);
        }

        .tier-value {
            font-size: 15px;
            font-weight: 700;
            color: #FFF;
        }

        .tier-value.highlight {
            color: #818CF8;
        }

        .tier-value.success {
            color: #10B981;
        }

        /* Architecture summary section */
        .arch-section {
            margin-top: 30px;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
        }

        @media (max-width: 900px) {
            .features-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        .feature-box {
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-md);
            padding: 18px;
        }

        .feature-box h4 {
            font-size: 15px;
            font-weight: 700;
            margin-bottom: 6px;
            color: #E0E7FF;
        }

        .feature-box p {
            font-size: 13px;
            color: var(--text-muted);
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            padding: 3px 10px;
            border-radius: 9999px;
            background: rgba(16, 185, 129, 0.15);
            color: #34D399;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Top Nav -->
        <header>
            <div class="logo-group">
                <div class="badge-pulse"></div>
                <div class="logo-title">Item Pricing & Commission API</div>
            </div>
            <div class="meta-badges">
                <span class="tag primary">Laravel 12 REST API</span>
                <span class="tag">OAuth2 Passport</span>
                <span class="tag success">Service Layer Pattern</span>
            </div>
        </header>

        <!-- Hero -->
        <section class="hero">
            <h1>Dynamic Pricing Engine & <br><span>Hierarchical Commission Calculation</span></h1>
            <p>A high-performance Laravel backend API demonstrating the Service Layer architectural pattern, Passport OAuth2 token-based authentication with role scopes, and multi-tier pricing profit algorithms.</p>
        </section>

        <!-- Main Interactive Console -->
        <div class="grid">
            <!-- Left Card: Interactive API Test -->
            <div class="card">
                <div class="card-header">
                    <div class="card-title">
                        <span>⚡ Live API Playground</span>
                    </div>
                    <span id="authStatus" class="status-badge">Authenticated (Admin)</span>
                </div>

                <div class="token-box">
                    <span class="token-val" id="tokenDisplay">Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJSUzI1NiJ9...</span>
                    <button class="btn btn-secondary" onclick="refreshToken()" style="padding: 4px 10px; font-size: 11px;">Re-Login</button>
                </div>

                <div class="input-group">
                    <label class="input-label">Select Item for Dynamic Pricing</label>
                    <select id="itemSelect" class="input-field">
                        <option value="1">Laptop Dell XPS (Base Price: 50,000,000 Tomans)</option>
                    </select>
                </div>

                <div class="input-group">
                    <label class="input-label">Custom Markup Profit Tiers (%)</label>
                    <input type="text" id="tiersInput" class="input-field" value="10, 25, 50" placeholder="e.g. 10, 20, 30">
                </div>

                <div class="input-group">
                    <label class="input-label">Active Commission</label>
                    <input type="text" id="commInput" class="input-field" value="5% (Admin Tier)" disabled>
                </div>

                <div style="display: flex; gap: 10px; margin-top: 20px;">
                    <button class="btn btn-primary" id="calcBtn" onclick="runCalculation()">
                        <span>🚀 Execute /api/calculate-items</span>
                    </button>
                    <button class="btn btn-secondary" onclick="fetchItems()">
                        <span>📋 Load Items Catalog</span>
                    </button>
                </div>

                <div class="pricing-tree" id="visualTiers">
                    <!-- Populated dynamically -->
                </div>
            </div>

            <!-- Right Card: Live JSON Response Viewer -->
            <div class="card">
                <div class="card-header">
                    <div class="card-title">
                        <span>💻 HTTP Response & Payload</span>
                    </div>
                    <span class="tag success" id="httpStatusTag">200 OK • application/json</span>
                </div>

                <div class="terminal" id="jsonOutput">/* Loading calculation response... */</div>
            </div>
        </div>

        <!-- System Architecture Highlights -->
        <div class="arch-section">
            <h3 style="font-size: 18px; margin-bottom: 16px; font-weight: 700;">🏗️ Key Architectural Features</h3>
            <div class="features-grid">
                <div class="feature-box">
                    <h4>Service Layer Architecture</h4>
                    <p>Clean separation of business logic with dedicated services (ItemService, PercentageService, CommissionService).</p>
                </div>
                <div class="feature-box">
                    <h4>OAuth2 Passport Authentication</h4>
                    <p>Secure Bearer Token authentication with role-based token scopes ('admin' / 'user').</p>
                </div>
                <div class="feature-box">
                    <h4>Hierarchical Commission</h4>
                    <p>Dynamic fallback logic prioritizing user-specific commission rates before default role-based rates.</p>
                </div>
                <div class="feature-box">
                    <h4>FormRequest Validation</h4>
                    <p>Strict nested array validation ensuring all item IDs and percentage parameters conform to financial rules.</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        let currentToken = '';

        async function init() {
            await loginAdmin();
            await populateItemDropdown();
            
            const params = new URLSearchParams(window.location.search);
            if(params.get('view') === 'catalog') {
                await fetchItems();
            } else {
                await runCalculation();
            }
        }

        async function populateItemDropdown() {
            try {
                const res = await fetch('/api/item', { headers: { 'Accept': 'application/json' } });
                const data = await res.json();
                if(data.items && data.items.length) {
                    const sel = document.getElementById('itemSelect');
                    sel.innerHTML = data.items.map(it => `<option value="${it.id}">${it.item_name} (Base Price: ${Number(it.price).toLocaleString()} Tomans)</option>`).join('');
                }
            } catch(e) {
                console.error(e);
            }
        }

        async function loginAdmin() {
            try {
                const res = await fetch('/api/login', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify({ username: 'admin_test', password: '123456' })
                });
                const data = await res.json();
                if(data.token) {
                    currentToken = data.token;
                    document.getElementById('tokenDisplay').innerText = 'Bearer ' + data.token.substring(0, 32) + '...';
                    document.getElementById('authStatus').innerText = 'Authenticated (Admin)';
                }
            } catch (err) {
                console.error(err);
            }
        }

        async function refreshToken() {
            await loginAdmin();
            await runCalculation();
        }

        async function fetchItems() {
            try {
                const res = await fetch('/api/item', {
                    headers: { 'Accept': 'application/json' }
                });
                const data = await res.json();
                document.getElementById('jsonOutput').innerText = JSON.stringify(data, null, 2);
                document.getElementById('httpStatusTag').innerText = '200 OK • GET /api/item';
                
                // Also display items catalog in visual container
                const container = document.getElementById('visualTiers');
                if(data.items && data.items.length) {
                    let html = '<div style="margin-top: 10px; font-weight: 700; font-size: 14px; color: #A5B4FC;">📦 Active Catalog Items in Database:</div>';
                    data.items.forEach(it => {
                        html += `
                            <div class="pricing-tier" style="grid-template-columns: 2fr 1fr 1fr;">
                                <div>
                                    <div class="tier-label">Product Name</div>
                                    <div class="tier-value highlight">${it.item_name}</div>
                                </div>
                                <div>
                                    <div class="tier-label">Item ID</div>
                                    <div class="tier-value">#${it.id}</div>
                                </div>
                                <div>
                                    <div class="tier-label">Base Price</div>
                                    <div class="tier-value success">${Number(it.price).toLocaleString()} Tomans</div>
                                </div>
                            </div>
                        `;
                    });
                    container.innerHTML = html;
                }
            } catch(e) {
                console.error(e);
            }
        }

        async function runCalculation() {
            const tiers = document.getElementById('tiersInput').value.split(',').map(n => parseFloat(n.trim())).filter(n => !isNaN(n));
            const itemId = parseInt(document.getElementById('itemSelect').value);

            const payload = {
                items: [
                    {
                        item_id: itemId,
                        percentages: tiers.length ? tiers : [10, 25, 50]
                    }
                ]
            };

            document.getElementById('calcBtn').innerText = '⏳ Calculating...';

            try {
                const res = await fetch('/api/calculate-items', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'Authorization': 'Bearer ' + currentToken
                    },
                    body: JSON.stringify(payload)
                });
                const data = await res.json();
                document.getElementById('jsonOutput').innerText = JSON.stringify(data, null, 2);
                document.getElementById('httpStatusTag').innerText = '200 OK • POST /api/calculate-items';

                renderVisualTiers(data[itemId]);
            } catch(e) {
                document.getElementById('jsonOutput').innerText = 'Error: ' + e.message;
            } finally {
                document.getElementById('calcBtn').innerText = '🚀 Execute /api/calculate-items';
            }
        }

        function renderVisualTiers(itemData) {
            const container = document.getElementById('visualTiers');
            if(!itemData || !itemData.prices) return;

            let html = '';
            for(const [pct, details] of Object.entries(itemData.prices)) {
                html += `
                    <div class="pricing-tier">
                        <div>
                            <div class="tier-label">Markup Tier</div>
                            <div class="tier-value highlight">+${pct}% Profit</div>
                        </div>
                        <div>
                            <div class="tier-label">Base Price</div>
                            <div class="tier-value">${itemData.original_price.toLocaleString()}</div>
                        </div>
                        <div>
                            <div class="tier-label">Total Profit (inc. 5% Comm)</div>
                            <div class="tier-value success">+${details.total_profit.toLocaleString()}</div>
                        </div>
                        <div>
                            <div class="tier-label">Final Selling Price</div>
                            <div class="tier-value" style="color: #6EE7B7; font-size: 16px;">${details.new_price.toLocaleString()} Tomans</div>
                        </div>
                    </div>
                `;
            }
            container.innerHTML = html;
        }

        window.onload = init;
    </script>
</body>
</html>
