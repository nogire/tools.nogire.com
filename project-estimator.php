<?php
$current_page = 'project-estimator';$page_title = "Advanced Project Scope Estimator | Nogire Financial Suite";
$page_description = "Estimate fixed-price contracts by breaking down milestones, adding complexity multipliers, and building profit buffers.";
$custom_schema = '
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebApplication",
  "name": "Fixed Price Project Scope & Proposal Estimator",
  "url": "https://nogire.com/project-estimator",
  "applicationCategory": "FinanceApplication",
  "operatingSystem": "All",
  "browserRequirements": "Requires JavaScript"
}
</script>';

include_once 'header.php';
?>

<!-- Main Content Area -->
<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex-grow w-full">
    <div class="text-center max-w-3xl mx-auto mb-8">
        <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">Project Scope & Proposal Estimator</h1>
        <p class="mt-2 text-base text-slate-600">Estimate fixed-price contracts by breaking down milestones, adding complexity multipliers, and building profit buffers.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        <div class="lg:col-span-7 space-y-6">
            <!-- Base Pricing & Complexity -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 card-shadow space-y-5">
                <h2 class="text-lg font-bold text-slate-900 flex items-center">
                    <svg class="w-5 h-5 text-brand-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                    Baseline Configuration
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Currency</label>
                        <select id="curr-sym" onchange="calcProject()" class="w-full p-3 border border-slate-300 rounded-xl font-bold text-slate-800 focus:ring-2 focus:ring-brand-500">
                            <optgroup label="Popular Global">
                                <option value="$">$ (USD)</option>
                                <option value="₹">₹ (INR)</option>
                                <option value="€">€ (EUR)</option>
                                <option value="£">£ (GBP)</option>
                                <option value="A$">A$ (AUD)</option>
                                <option value="C$">C$ (CAD)</option>
                                <option value="S$">S$ (SGD)</option>
                                <option value="AED">AED (UAE Dirham)</option>
                            </optgroup>
                            <optgroup label="Asia Pacific">
                                <option value="¥">¥ (JPY - Japan)</option>
                                <option value="HK$">HK$ (Hong Kong)</option>
                                <option value="₱">₱ (PHP - Philippines)</option>
                                <option value="Rs">Rs (PKR - Pakistan)</option>
                                <option value="RM">RM (MYR - Malaysia)</option>
                                <option value="Rp">Rp (IDR - Indonesia)</option>
                                <option value="฿">฿ (THB - Thailand)</option>
                                <option value="₫">₫ (VND - Vietnam)</option>
                                <option value="₩">₩ (KRW - S. Korea)</option>
                                <option value="NZ$">NZ$ (New Zealand)</option>
                            </optgroup>
                            <optgroup label="Europe & Middle East">
                                <option value="CHF">CHF (Swiss Franc)</option>
                                <option value="kr">SEK/NOK/DKK (Nordic kr)</option>
                                <option value="zł">zł (PLN - Poland)</option>
                                <option value="SAR">SAR (Saudi Riyal)</option>
                                <option value="QAR">QAR (Qatari Riyal)</option>
                            </optgroup>
                            <optgroup label="Americas & Africa">
                                <option value="R$">R$ (BRL - Brazil)</option>
                                <option value="MXN$">MXN$ (Mexico)</option>
                                <option value="R">R (ZAR - South Africa)</option>
                                <option value="₦">₦ (NGN - Nigeria)</option>
                                <option value="EGP">EGP (Egypt)</option>
                                <option value="KSh">KSh (Kenya)</option>
                            </optgroup>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Target Base Hourly Rate</label>
                        <input type="number" id="base-rate" value="65" min="1" oninput="calcProject()" class="w-full p-3 border border-slate-300 rounded-xl font-bold text-slate-900 focus:ring-2 focus:ring-brand-500">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Timeline Urgency</label>
                        <select id="rush-multiplier" onchange="calcProject()" class="w-full p-3 border border-slate-300 rounded-xl font-bold text-slate-800 focus:ring-2 focus:ring-brand-500">
                            <option value="1.0">Standard Pace (1x)</option>
                            <option value="1.25">Fast-Track (+25% Rush)</option>
                            <option value="1.5">Critical Emergency (+50% Rush)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Scope Creep & Risk Buffer</label>
                        <select id="risk-buffer" onchange="calcProject()" class="w-full p-3 border border-slate-300 rounded-xl font-bold text-slate-800 focus:ring-2 focus:ring-brand-500">
                            <option value="1.10">Low Risk (+10%)</option>
                            <option value="1.20" selected>Standard Buffer (+20%)</option>
                            <option value="1.35">High Uncertainty (+35%)</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Phase Breakup Builder -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 card-shadow space-y-4">
                <div class="flex justify-between items-center">
                    <h2 class="text-lg font-bold text-slate-900">Milestone Phase Hours</h2>
                    <button onclick="addPhase()" class="text-xs font-bold text-brand-700 bg-brand-50 px-3 py-1.5 rounded-lg border border-brand-200/60 hover:bg-brand-100 transition-all">+ Add Phase</button>
                </div>

                <div id="phases-container" class="space-y-3">
                    <!-- JS injected rows -->
                </div>
            </div>
        </div>

        <!-- Summary Output -->
        <div class="lg:col-span-5 space-y-6">
            <div class="bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 rounded-2xl p-6 sm:p-8 text-white card-shadow">
                <span class="text-xs font-bold uppercase tracking-wider text-brand-400 block mb-1">Total Fixed Project Estimate</span>
                <div class="flex items-baseline space-x-1 my-2">
                    <span class="curr-disp text-3xl font-extrabold text-brand-400">$</span>
                    <span id="total-quote" class="text-4xl sm:text-5xl font-black tracking-tight">0.00</span>
                </div>
                <p class="text-xs text-slate-400 mt-1">Adjusted for rush urgency and scope contingency.</p>

                <div class="mt-6 pt-6 border-t border-slate-700/60 space-y-3 text-sm">
                    <div class="flex justify-between items-center text-slate-300">
                        <span>Total Estimated Hours:</span>
                        <span id="sum-hours" class="font-bold text-white">0 hrs</span>
                    </div>
                    <div class="flex justify-between items-center text-slate-300">
                        <span>Base Raw Work Value:</span>
                        <span id="sum-raw" class="font-bold text-slate-200">$0.00</span>
                    </div>
                    <div class="flex justify-between items-center text-slate-300">
                        <span>Risk & Rush Margins:</span>
                        <span id="sum-margin" class="font-bold text-brand-400">+$0.00</span>
                    </div>
                    <div class="flex justify-between items-center text-slate-300">
                        <span>Upfront Deposit (50%):</span>
                        <span id="sum-deposit" class="font-bold text-white">$0.00</span>
                    </div>
                </div>

                <button onclick="copyProposalSummary()" class="mt-6 w-full py-3 px-4 bg-brand-600 hover:bg-brand-500 text-white font-bold rounded-xl transition-all shadow-lg flex items-center justify-center space-x-2">
                    <span id="copy-btn-text">Copy Proposal Breakdown</span>
                </button>
            </div>
        </div>

    </div>
</main>

<script>
    let phases = [
        { name: 'Discovery & Wireframing', hours: 15 },
        { name: 'Core Design & Development', hours: 45 },
        { name: 'QA, Testing & Deployment', hours: 20 }
    ];

    function renderPhases() {
        const container = document.getElementById('phases-container');
        container.innerHTML = '';
        phases.forEach((p, idx) => {
            const row = document.createElement('div');
            row.className = 'flex items-center space-x-2';
            row.innerHTML = `
                <input type="text" value="${p.name}" oninput="phases[${idx}].name = this.value; calcProject();" class="flex-grow p-2.5 text-sm border border-slate-300 rounded-xl font-medium focus:ring-2 focus:ring-brand-500">
                <div class="w-24 relative">
                    <input type="number" value="${p.hours}" min="0" oninput="phases[${idx}].hours = parseFloat(this.value)||0; calcProject();" class="w-full p-2.5 text-sm border border-slate-300 rounded-xl font-bold text-right pr-7 focus:ring-2 focus:ring-brand-500">
                    <span class="absolute right-2.5 top-2.5 text-xs text-slate-400 font-bold">h</span>
                </div>
                ${phases.length > 1 ? `<button onclick="removePhase(${idx})" class="p-2.5 text-slate-400 hover:text-red-500 transition-colors">&times;</button>` : ''}
            `;
            container.appendChild(row);
        });
        calcProject();
    }

    function addPhase() {
        phases.push({ name: 'Revision & Handover Phase', hours: 10 });
        renderPhases();
    }

    function removePhase(idx) {
        phases.splice(idx, 1);
        renderPhases();
    }

    function calcProject() {
        const sym = document.getElementById('curr-sym').value;
        const rate = parseFloat(document.getElementById('base-rate').value) || 0;
        const rush = parseFloat(document.getElementById('rush-multiplier').value) || 1;
        const risk = parseFloat(document.getElementById('risk-buffer').value) || 1;

        document.querySelectorAll('.curr-disp').forEach(e => e.textContent = sym);

        const totalHours = phases.reduce((acc, curr) => acc + (curr.hours || 0), 0);
        const rawCost = totalHours * rate;
        const finalQuote = rawCost * rush * risk;
        const margin = finalQuote - rawCost;

        document.getElementById('total-quote').textContent = finalQuote.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
        document.getElementById('sum-hours').textContent = totalHours + ' hrs';
        document.getElementById('sum-raw').textContent = sym + rawCost.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
        document.getElementById('sum-margin').textContent = '+' + sym + margin.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
        document.getElementById('sum-deposit').textContent = sym + (finalQuote * 0.5).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
    }

    function copyProposalSummary() {
        const sym = document.getElementById('curr-sym').value;
        const total = document.getElementById('total-quote').textContent;
        const deposit = document.getElementById('sum-deposit').textContent;

        let breakdown = phases.map(p => `- ${p.name}: ${p.hours} hrs`).join('\n');
        let text = `PROJECT SCOPE ESTIMATE\n-------------------\nMilestones:\n${breakdown}\n\nTotal Estimated Price: ${sym}${total}\nUpfront Deposit (50%): ${deposit}\nCalculated via nogire.com`;

        navigator.clipboard.writeText(text).then(() => {
            const btn = document.getElementById('copy-btn-text');
            btn.textContent = 'Copied to Clipboard!';
            setTimeout(() => btn.textContent = 'Copy Proposal Breakdown', 2000);
        });
    }

    document.addEventListener('DOMContentLoaded', renderPhases);
</script>

<?php
include_once 'footer.php';
?>