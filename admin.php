<?php
// Start session for auth checks
session_start();

// Check if user is logged in as admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit;
}

// Reusing existing database connection logic through api.php (or include db.php directly for cleaner separation)
// We will build a standalone dashboard page that fetches data from api.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Interior Studio</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=EB+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <style>
        :root {
            --wood-dark: #242424;
            --wood-accent: #8b7355; 
            --wood-light: #f4f1ea;
            --wood-border: #e0e0e0;
            --wood-text-muted: #666;
            --wood-grey: #f9f9f9;
            --font-serif: 'EB Garamond', serif;
            --font-sans: 'Inter', sans-serif;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        body {
            font-family: var(--font-sans);
            color: var(--wood-dark);
            background-color: #f5f5f5;
            margin: 0;
            padding: 0;
        }

        /* Layout */
        .admin-layout {
            display: grid;
            grid-template-columns: 260px 1fr;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            background: var(--wood-dark);
            color: #fff;
            padding: 30px 20px;
            display: flex;
            flex-direction: column;
        }

        .brand {
            font-family: var(--font-serif);
            font-size: 24px;
            color: #fff;
            margin-bottom: 50px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .nav-item {
            padding: 12px 15px;
            color: rgba(255,255,255,0.7);
            cursor: pointer;
            border-radius: 8px;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 14px;
            transition: var(--transition);
        }

        .nav-item:hover, .nav-item.active {
            background: rgba(255,255,255,0.1);
            color: #fff;
        }

        .logout-btn {
            margin-top: auto;
            color: #ff6b6b;
        }

        /* Main Content */
        .main-content {
            padding: 40px;
            overflow-y: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
        }

        h2 { font-family: var(--font-serif); font-size: 32px; font-weight: 500; margin: 0; }
        
        .btn-refresh {
            background: #fff;
            border: 1px solid var(--wood-border);
            padding: 8px 16px;
            border-radius: 6px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            transition: var(--transition);
        }
        .btn-refresh:hover { background: var(--wood-grey); }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: #fff;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.03);
            display: flex;
            align-items: center;
            gap: 24px;
            transition: var(--transition);
        }
        .stat-card:hover { transform: translateY(-5px); box-shadow: 0 10px 30px rgba(0,0,0,0.06); }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }
        
        .stat-label { font-size: 12px; text-transform: uppercase; color: #888; letter-spacing: 0.05em; font-weight: 600; margin-bottom: 5px; }
        .stat-value { font-size: 32px; font-weight: 700; color: var(--wood-dark); margin: 0; }

        /* Tables */
        .table-card {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.03);
            overflow: hidden;
        }

        .table-header {
            padding: 25px 30px;
            border-bottom: 1px solid var(--wood-border);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 15px 30px; font-size: 12px; text-transform: uppercase; color: #888; font-weight: 600; border-bottom: 1px solid var(--wood-border); background: #fafafa; }
        td { padding: 20px 30px; border-bottom: 1px solid var(--wood-border); font-size: 14px; color: #333; }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background: #fafafa; }

        .badge { padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; }
        .badge-premium { background: #e3f2fd; color: #1565c0; }
        .badge-basic { background: #f5f5f5; color: #616161; }
        .badge-luxurious { background: #fff8e1; color: #ff8f00; }

        .btn-action { border: none; background: none; cursor: pointer; color: #888; transition: color 0.2s; padding: 5px; }
        .btn-action:hover { color:var(--wood-dark); }
        .btn-delete:hover { color: #ff5252; }

        /* Responsive */
        @media (max-width: 900px) {
            .admin-layout { grid-template-columns: 80px 1fr; }
            .sidebar span { display: none; }
            .brand span { display: none; }
            .sidebar { padding: 20px 10px; align-items: center; }
            .nav-item { justify-content: center; padding: 15px; }
        }
        @media (max-width: 768px) {
            .admin-layout { display: block; }
            .sidebar { display: none; } /* Add mobile toggle if needed */
            .main-content { padding: 20px; }
            .stats-grid { grid-template-columns: 1fr; }
            /* Mobile Table Card View */
            thead { display: none; }
            tr { display: block; border: 1px solid var(--wood-border); margin-bottom: 15px; border-radius: 12px; padding: 15px; }
            td { display: flex; justify-content: space-between; padding: 10px 0; border: none; border-bottom: 1px solid #eee; }
            td:last-child { border: none; }
            td::before { content: attr(data-label); font-weight: 600; color: #888; font-size: 12px; }
        }

        [x-cloak] { display: none !important; }
    </style>
</head>
<body>

<div class="admin-layout" x-data="adminApp()" x-init="init()" x-cloak>
    
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="brand">
            <i data-lucide="layout" style="color:var(--wood-accent)"></i>
            <span>Admin Panel</span>
        </div>
        
        <div @click="view = 'dashboard'" :class="view === 'dashboard' ? 'active' : ''" class="nav-item">
            <i data-lucide="layout-dashboard"></i> <span>Dashboard</span>
        </div>
        <div @click="view = 'leads'" :class="view === 'leads' ? 'active' : ''" class="nav-item">
            <i data-lucide="users"></i> <span>Leads / Quotes</span>
        </div>
        
        <div @click="logout()" class="nav-item logout-btn">
            <i data-lucide="log-out"></i> <span>Logout</span>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        
        <!-- Header -->
        <div class="header">
            <h2 x-text="view === 'dashboard' ? 'Dashboard Overview' : 'Manage Leads'"></h2>
            <button @click="refreshData()" class="btn-refresh">
                <i data-lucide="refresh-cw" size="14"></i> Refresh
            </button>
        </div>

        <!-- Dashboard View -->
        <div x-show="view === 'dashboard'" class="fade-in">
            <!-- Stats -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon" style="background: #e0f2f1; color: #00897b;"><i data-lucide="file-text"></i></div>
                    <div>
                        <div class="stat-label">Total Quotes</div>
                        <div class="stat-value" x-text="stats.total_requests">0</div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background: #e3f2fd; color: #1976d2;"><i data-lucide="indian-rupee"></i></div>
                    <div>
                        <div class="stat-label">Est. Revenue</div>
                        <div class="stat-value" x-text="formatINR(stats.total_revenue)">₹0</div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background: #fff3e0; color: #f57c00;"><i data-lucide="star"></i></div>
                    <div>
                        <div class="stat-label">Popular Plan</div>
                        <div class="stat-value" x-text="stats.popular_plan">-</div>
                    </div>
                </div>
            </div>

            <!-- Recent Activity Table -->
            <div class="table-card">
                <div class="table-header">
                    <h3 style="margin: 0; font-size: 16px;">Recent Inquiries</h3>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>Customer</th>
                            <th>Amount</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="activity in stats.recent_activity">
                            <tr>
                                <td data-label="Customer" style="font-weight: 500;" x-text="activity.customer_name"></td>
                                <td data-label="Amount" style="font-weight: 600; color: var(--wood-accent);" x-text="formatINR(activity.total_cost)"></td>
                                <td data-label="Date" x-text="formatDate(activity.created_at)"></td>
                            </tr>
                        </template>
                        <tr x-show="!stats.recent_activity || stats.recent_activity.length === 0">
                            <td colspan="3" style="text-align: center; color: #999;">No recent activity</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Leads View -->
        <div x-show="view === 'leads'" class="fade-in">
            <div class="table-card">
                <table>
                    <thead>
                        <tr>
                            <th>Client Details</th>
                            <th>Property</th>
                            <th>Plan</th>
                            <th>Estimate</th>
                            <th>Date</th>
                            <th style="text-align: right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="q in quotations">
                            <tr>
                                <td data-label="Client">
                                    <div style="font-weight: 600;" x-text="q.customer_name"></div>
                                    <div style="font-size: 12px; color: #888;" x-text="q.contact_number || 'N/A'"></div>
                                </td>
                                <td data-label="Property">
                                    <div x-text="q.property_type + ' (' + q.bhk + ')'"></div>
                                    <div style="font-size: 12px; color: #888;" x-text="q.carpet_area + ' sq.ft'"></div>
                                </td>
                                <td data-label="Plan">
                                    <span class="badge" :class="'badge-' + q.budget_type.toLowerCase()" x-text="q.budget_type"></span>
                                </td>
                                <td data-label="Estimate" style="font-weight: 600; color: var(--wood-accent);" x-text="formatINR(q.total_cost)"></td>
                                <td data-label="Date" x-text="formatDate(q.created_at)"></td>
                                <td data-label="Actions" style="text-align: right;">
                                    <button @click="downloadPDF(q)" class="btn-action" title="Download Quote"><i data-lucide="download" size="18"></i></button>
                                    <button @click="deleteQuote(q.id)" class="btn-action btn-delete" title="Delete"><i data-lucide="trash-2" size="18"></i></button>
                                </td>
                            </tr>
                        </template>
                        <tr x-show="userError">
                             <td colspan="6" style="text-align: center; padding: 40px; color: var(--wood-text-muted);">
                                Failed to load data. <button @click="init()" style="color:blue;text-decoration:underline;border:none;background:none;cursor:pointer;">Retry</button>
                             </td>
                        </tr>
                        <tr x-show="quotations.length === 0 && !userError">
                            <td colspan="6" style="text-align: center; padding: 40px; color: #999;">No quotations found yet.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

    </main>
</div>

<!-- PDF Generation Helper (Invisible) -->
<div id="pdf-container" style="position: absolute; left: -9999px; top: 0;"></div>

<!-- Scripts -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

<script>
    function adminApp() {
        return {
            view: 'dashboard',
            stats: { total_requests: 0, total_revenue: 0, popular_plan: '-', recent_activity: [] },
            quotations: [],
            userError: false,

            init() {
                this.fetchStats();
                this.fetchQuotations();
                this.$watch('view', () => {
                   this.$nextTick(() => lucide.createIcons());
                });
            },

            async fetchStats() {
                try {
                    const res = await fetch('api.php?action=admin_stats');
                    if (res.ok) {
                        this.stats = await res.json();
                    } else if (res.status === 403) {
                        window.location.href = 'index.php'; // Redirect if session expired
                    }
                } catch(e) { console.error(e); }
            },

            async fetchQuotations() {
                try {
                    this.userError = false;
                    const res = await fetch('api.php?action=quotations');
                    if (res.ok) {
                        this.quotations = await res.json();
                        this.$nextTick(() => lucide.createIcons());
                    } else {
                        if (res.status === 403) window.location.href = 'index.php';
                        this.userError = true;
                    }
                } catch(e) { console.error(e); this.userError = true; }
            },

            refreshData() {
                if (this.view === 'dashboard') this.fetchStats();
                else this.fetchQuotations();
            },
            
            async logout() {
                await fetch('api.php?action=logout');
                window.location.href = 'index.php';
            },

            async deleteQuote(id) {
                if(!confirm('Are you sure you want to permanently delete this record?')) return;
                try {
                    await fetch('api.php?action=delete_quotation', {
                        method: 'POST',
                        body: JSON.stringify({ id })
                    });
                    this.fetchQuotations(); 
                    this.fetchStats(); // Update stats too
                } catch(e) { alert('Example error'); }
            },
            
            async downloadPDF(data) {
                // Rates map (must match index.php)
                const rates = { Basic: 700, Premium: 1200, Luxurious: 1800 };
                
                // Calculate base and addons cost
                const rate = rates[data.budget_type] || 0;
                const baseCost = data.carpet_area * rate;
                const addOnCost = data.total_cost - baseCost;

                const container = document.createElement('div');
                container.style.position = 'absolute';
                container.style.left = '-9999px';
                container.style.top = '0';
                container.style.width = '800px';
                container.style.backgroundColor = '#ffffff';
                container.style.color = '#333';
                container.style.fontFamily = "'Inter', sans-serif";
                container.style.padding = '60px';

                container.innerHTML = `
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 60px; border-bottom: 2px solid #eee; padding-bottom: 30px;">
                        <div>
                            <h1 style="font-family: 'EB Garamond', serif; font-size: 32px; margin: 0; color: #242424;">INTERIOR STUDIO</h1>
                            <p style="font-size: 12px; color: #8b7355; text-transform: uppercase; letter-spacing: 0.2em; margin-top: 4px;">Premium Design Solutions</p>
                        </div>
                        <div style="text-align: right;">
                            <h2 style="font-size: 14px; font-weight: 700; margin: 0;">QUOTATION</h2>
                            <p style="font-size: 12px; color: #777; margin-top: 4px;">Date: ${new Date(data.created_at).toLocaleDateString()}</p>
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 40px; margin-bottom: 60px;">
                        <div>
                            <h3 style="font-size: 12px; font-weight: 700; color: #999; text-transform: uppercase; margin-bottom: 15px;">Customer Details</h3>
                            <p style="font-size: 16px; font-weight: 600; margin: 0;">${data.customer_name}</p>
                            <p style="font-size: 14px; color: #555; margin: 4px 0;">${data.property_type} (${data.bhk})</p>
                            <p style="font-size: 14px; color: #555; margin: 0;">Area: ${data.carpet_area} sq. ft.</p>
                            <p style="font-size: 14px; color: #555; margin: 0;">Contact: ${data.contact_number || 'N/A'}</p>
                        </div>
                        <div style="background-color: #f9f9f9; padding: 25px; border-radius: 4px; text-align: right; border: 1px solid #eee;">
                            <h3 style="font-size: 12px; font-weight: 700; color: #999; text-transform: uppercase; margin-bottom: 10px;">Total Estimate</h3>
                            <p style="font-size: 28px; font-weight: 700; margin: 0; color: #8b7355;">${this.formatINR(data.total_cost)}</p>
                            <p style="font-size: 12px; color: #777; margin-top: 4px;">Plan: ${data.budget_type}</p>
                        </div>
                    </div>

                    <div style="margin-bottom: 60px;">
                        <h3 style="font-size: 12px; font-weight: 700; color: #999; text-transform: uppercase; margin-bottom: 20px;">Cost Breakdown</h3>
                        <table style="width: 100%; border-collapse: collapse;">
                            <thead>
                                <tr style="background-color: #242424; color: #ffffff;">
                                    <th style="text-align: left; padding: 12px 15px; font-size: 11px; text-transform: uppercase;">Description</th>
                                    <th style="text-align: right; padding: 12px 15px; font-size: 11px; text-transform: uppercase;">Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr style="border-bottom: 1px solid #eee;">
                                    <td style="padding: 15px; font-size: 13px; font-weight: 600;">Base Construction Cost <span style="font-weight:400;color:#777">(${data.carpet_area} sq.ft × ${this.formatINR(rate)})</span></td>
                                    <td style="padding: 15px; font-size: 13px; text-align: right; font-weight: 600;">${this.formatINR(baseCost)}</td>
                                </tr>
                                ${addOnCost > 0 ? `
                                <tr style="border-bottom: 1px solid #eee;">
                                    <td style="padding: 15px; font-size: 13px; font-weight: 600;">Additional Requirements (Furniture & Services)</td>
                                    <td style="padding: 15px; font-size: 13px; text-align: right; font-weight: 600;">${this.formatINR(addOnCost)}</td>
                                </tr>` : ''}
                                <tr style="background-color: #fafafa;">
                                    <td style="padding: 15px; font-size: 14px; font-weight: 700;">Grand Total</td>
                                    <td style="padding: 15px; font-size: 14px; text-align: right; font-weight: 700; color: #8b7355;">${this.formatINR(data.total_cost)}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div style="display: flex; justify-content: space-between; margin-top: 100px;">
                        <div style="width: 200px; text-align: center;">
                            <div style="border-top: 1px solid #242424; padding-top: 10px;">
                                <p style="font-size: 12px; font-weight: 600; margin: 0;">Customer Signature</p>
                            </div>
                        </div>
                        <div style="width: 200px; text-align: center;">
                            <div style="border-top: 1px solid #242424; padding-top: 10px;">
                                <p style="font-size: 12px; font-weight: 600; margin: 0;">Studio Representative</p>
                            </div>
                        </div>
                    </div>
                `;

                document.body.appendChild(container);

                try {
                    const canvas = await html2canvas(container, { scale: 2 });
                    const imgData = canvas.toDataURL('image/png');
                    const { jsPDF } = window.jspdf;
                    const pdf = new jsPDF('p', 'mm', 'a4');
                    const imgProps = pdf.getImageProperties(imgData);
                    const pdfWidth = pdf.internal.pageSize.getWidth();
                    const pdfHeight = (imgProps.height * pdfWidth) / imgProps.width;
                    pdf.addImage(imgData, 'PNG', 0, 0, pdfWidth, pdfHeight);
                    pdf.save(`Quotation_${data.customer_name.replace(/\s+/g, '_')}_${data.id}.pdf`);
                } catch (error) {
                    console.error('PDF Generation Error:', error);
                    alert('Error generating PDF');
                } finally {
                    document.body.removeChild(container);
                }
            },

            // Formatters
            formatINR(amount) {
                if (!amount) return '₹0';
                return new Intl.NumberFormat('en-IN', {
                    style: 'currency',
                    currency: 'INR',
                    maximumFractionDigits: 0
                }).format(amount);
            },
            
            formatDate(dateString) {
                return new Date(dateString).toLocaleDateString('en-IN', {
                    year: 'numeric', month: 'short', day: 'numeric'
                });
            }
        }
    }
</script>

</body>
</html>
