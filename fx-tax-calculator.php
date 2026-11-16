<?php
$current_page = 'fx-tax';
$page_title = "FX & Foreign Tax Net Calculator | Nogire Financial Suite";
$page_description = "Calculate net payout from international wire transfers after platform transaction fees, exchange rate markups, withholding taxes, and local taxes.";
$custom_schema = '
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebApplication",
  "name": "Cross-Border FX & Foreign Tax Net Calculator",
  "url": "https://nogire.com/fx-tax-calculator",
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
        <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">Cross-Border FX & Tax Net Calculator</h1>
        <p class="mt-2 text-base text-slate-600">Calculate net payout from international wire transfers after platform transaction fees, exchange rate markups, withholding taxes, and local taxes.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        <div class="lg:col-span-7 space-y-6">
            <!-- Transaction Setup -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 card-shadow space-y-5">
                <h2 class="text-lg font-bold text-slate-900 flex items-center">
                    <svg class="w-5 h-5 text-brand-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Invoice & FX Configuration
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Invoice Currency</label>
                        <select id="curr-sym" onchange="calcFX()" class="w-full p-3 border border-slate-300 rounded-xl font-bold text-slate-800 focus:ring-2 focus:ring-brand-500">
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
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Gross Invoice Amount</label>
                        <input type="number" id="gross-amount" value="5000" min="0" oninput="calcFX()" class="w-full p-3 border border-slate-300 rounded-xl font-bold text-slate-900 focus:ring-2 focus:ring-brand-500">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Payout Method & Platform Fee</label>
                        <select id="gateway-preset" onchange="applyGatewayPreset(); calcFX();" class="w-full p-3 border border-slate-300 rounded-xl font-bold text-slate-800 focus:ring-2 focus:ring-brand-500">
                            <option value="wise">Wise (0.45% + $0.50)</option>
                            <option value="payoneer">Payoneer (3.0% + $1.50)</option>
                            <option value="stripe">Stripe International (4.4% + $0.30)</option>
                            <option value="paypal">PayPal Cross-Border (5.0% + $0.49)</option>
                            <option value="swift">SWIFT Wire Transfer (Flat $25.00)</option>
                            <option value="custom">Custom Percentage / Flat Fee</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">FX Spread Loss Markup (%)</label>
                        <input type="number" id="fx-spread" value="1.5" step="0.1" min="0" oninput="calcFX()" class="w-full p-3 border border-slate-300 rounded-xl font-bold text-slate-900 focus:ring-2 focus:ring-brand-500">
                        <span class="text-[11px] text-slate-400 mt-0.5 block">Bank rate markup difference hidden in exchange rates.</span>
                    </div>
                </div>

                <!-- Custom Gateway Fee Inputs (Toggled automatically) -->
                <div id="custom-fee-container" class="hidden grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Custom Gateway Fee (%)</label>
                        <input type="number" id="custom-pct" value="2.0" step="0.1" min="0" oninput="calcFX()" class="w-full p-3 border border-slate-300 rounded-xl font-bold text-slate-900 focus:ring-2 focus:ring-brand-500">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Custom Flat Fee</label>
                        <input type="number" id="custom-flat" value="0.00" step="0.5" min="0" oninput="calcFX()" class="w-full p-3 border border-slate-300 rounded-xl font-bold text-slate-900 focus:ring-2 focus:ring-brand-500">
                    </div>
                </div>
            </div>

            <!-- Tax Deductions -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 card-shadow space-y-4">
                <h2 class="text-lg font-bold text-slate-900 flex items-center">
                    <svg class="w-5 h-5 text-brand-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 14l2 2 4-4m5 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    International Tax & Deductions
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Foreign Withholding Tax (WHT %)</label>
                        <input type="number" id="wht-rate" value="10" min="0" max="100" step="0.5" oninput="calcFX()" class="w-full p-3 border border-slate-300 rounded-xl font-bold text-slate-900 focus:ring-2 focus:ring-brand-500">
                        <span class="text-[11px] text-slate-400 mt-0.5 block">Tax deducted upfront by client's country (e.g. US 10% / 30%).</span>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Local Income Tax Rate (%)</label>
                        <input type="number" id="local-tax" value="15" min="0" max="100" step="0.5" oninput="calcFX()" class="w-full p-3 border border-slate-300 rounded-xl font-bold text-slate-900 focus:ring-2 focus:ring-brand-500">
                        <span class="text-[11px] text-slate-400 mt-0.5 block">Income tax owed in your home jurisdiction.</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Summary Output -->
        <div class="lg:col-span-5 space-y-6">
            <div class="bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 rounded-2xl p-6 sm:p-8 text-white card-shadow">
                <span class="text-xs font-bold uppercase tracking-wider text-brand-400 block mb-1">Net In-Bank Payout</span>
                <div class="flex items-baseline space-x-1 my-2">
                    <span class="curr-disp text-3xl font-extrabold text-brand-400">$</span>
                    <span id="net-payout" class="text-4xl sm:text-5xl font-black tracking-tight">0.00</span>
                </div>
                <p class="text-xs text-slate-400 mt-1">Actual take-home money after all deductions.</p>

                <div class="mt-6 pt-6 border-t border-slate-700/60 space-y-3 text-sm">
                    <div class="flex justify-between items-center text-slate-300">
                        <span>Gross Invoice Value:</span>
                        <span id="sum-gross" class="font-bold text-white">$0.00</span>
                    </div>
                    <div class="flex justify-between items-center text-slate-300">
                        <span>Gateway Fees:</span>
                        <span id="sum-gateway-fee" class="font-bold text-red-400">-$0.00</span>
                    </div>
                    <div class="flex justify-between items-center text-slate-300">
                        <span>FX Rate Markup Loss:</span>
                        <span id="sum-fx-loss" class="font-bold text-amber-400">-$0.00</span>
                    </div>
                    <div class="flex justify-between items-center text-slate-300">
                        <span>Foreign Withholding Tax (WHT):</span>
                        <span id="sum-wht" class="font-bold text-red-400">-$0.00</span>
                    </div>
                    <div class="flex justify-between items-center text-slate-300">
                        <span>Estimated Local Tax:</span>
                        <span id="sum-local-tax" class="font-bold text-slate-300">-$0.00</span>
                    </div>
                    <div class="flex justify-between items-center pt-2 border-t border-slate-800 text-slate-200">
                        <span class="text-xs font-semibold text-slate-400">Effective Total Loss Ratio:</span>
                        <span id="sum-loss-pct" class="font-bold text-brand-400">0.0%</span>
                    </div>
                </div>

                <div class="mt-6 p-4 rounded-xl bg-slate-800/80 border border-slate-700/80">
                    <span class="text-xs text-slate-400 font-bold block mb-1 uppercase tracking-wider">Required Client Invoice</span>
                    <div class="text-xl font-bold text-white flex items-center justify-between">
                        <span>To Receive Exact Amount:</span>
                        <span class="text-brand-400"><span class="curr-disp">$</span><span id="required-invoice">0.00</span></span>
                    </div>
                </div>

                <button onclick="copyFXSummary()" class="mt-6 w-full py-3 px-4 bg-brand-600 hover:bg-brand-500 text-white font-bold rounded-xl transition-all shadow-lg flex items-center justify-center space-x-2">
                    <span id="copy-btn-text">Copy Financial Breakdown</span>
                </button>
            </div>
        </div>

    </div>
</main>

<script>
    const gatewayPresets = {
        wise: { pct: 0.45, flat: 0.50, fx: 0.4 },
        payoneer: { pct: 3.0, flat: 1.50, fx: 2.0 },
        stripe: { pct: 4.4, flat: 0.30, fx: 1.0 },
        paypal: { pct: 5.0, flat: 0.49, fx: 3.0 },
        swift: { pct: 0.0, flat: 25.00, fx: 1.5 },
        custom: { pct: 0.0, flat: 0.0, fx: 1.0 }
    };

    function applyGatewayPreset() {
        const presetKey = document.getElementById('gateway-preset').value;
        const customContainer = document.getElementById('custom-fee-container');

        if (presetKey === 'custom') {
            customContainer.classList.remove('hidden');
        } else {
            customContainer.classList.add('hidden');
            if (gatewayPresets[presetKey]) {
                document.getElementById('fx-spread').value = gatewayPresets[presetKey].fx;
            }
        }
    }

    function calcFX() {
        const sym = document.getElementById('curr-sym').value;
        const gross = parseFloat(document.getElementById('gross-amount').value) || 0;
        const presetKey = document.getElementById('gateway-preset').value;
        
        let pctFee = 0;
        let flatFee = 0;

        if (presetKey === 'custom') {
            pctFee = parseFloat(document.getElementById('custom-pct').value) || 0;
            flatFee = parseFloat(document.getElementById('custom-flat').value) || 0;
        } else if (gatewayPresets[presetKey]) {
            pctFee = gatewayPresets[presetKey].pct;
            flatFee = gatewayPresets[presetKey].flat;
        }

        const fxSpreadPct = (parseFloat(document.getElementById('fx-spread').value) || 0) / 100;
        const whtPct = (parseFloat(document.getElementById('wht-rate').value) || 0) / 100;
        const localTaxPct = (parseFloat(document.getElementById('local-tax').value) || 0) / 100;

        document.querySelectorAll('.curr-disp').forEach(e => e.textContent = sym);

        // Deductions Calculations
        const gatewayFee = (gross * (pctFee / 100)) + flatFee;
        const fxLoss = gross * fxSpreadPct;
        const whtDeduction = gross * whtPct;
        
        const grossAfterForeignDeductions = Math.max(0, gross - gatewayFee - fxLoss - whtDeduction);
        const localTaxDeduction = grossAfterForeignDeductions * localTaxPct;
        
        const netPayout = Math.max(0, grossAfterForeignDeductions - localTaxDeduction);
        const totalDeductions = gross - netPayout;
        const lossPct = gross > 0 ? (totalDeductions / gross) * 100 : 0;

        // Required Invoice Calculation (Reverse Formula)
        // Net = (Gross * (1 - pctFee - fx - wht) - flatFee) * (1 - localTax)
        const CombinedPctLoss = (pctFee / 100) + fxSpreadPct + whtPct;
        const TaxMultiplier = 1 - localTaxPct;
        
        let reqGross = 0;
        const denominator = (1 - CombinedPctLoss) * TaxMultiplier;

        if (denominator > 0) {
            reqGross = (gross + (flatFee * TaxMultiplier)) / denominator;
        }

        // Render
        document.getElementById('net-payout').textContent = netPayout.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
        document.getElementById('sum-gross').textContent = sym + gross.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
        document.getElementById('sum-gateway-fee').textContent = '-' + sym + gatewayFee.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
        document.getElementById('sum-fx-loss').textContent = '-' + sym + fxLoss.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
        document.getElementById('sum-wht').textContent = '-' + sym + whtDeduction.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
        document.getElementById('sum-local-tax').textContent = '-' + sym + localTaxDeduction.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
        document.getElementById('sum-loss-pct').textContent = lossPct.toFixed(1) + '%';
        document.getElementById('required-invoice').textContent = reqGross.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
    }

    function copyFXSummary() {
        const sym = document.getElementById('curr-sym').value;
        const gross = document.getElementById('sum-gross').textContent;
        const net = document.getElementById('net-payout').textContent;
        const gateway = document.getElementById('sum-gateway-fee').textContent;
        const fx = document.getElementById('sum-fx-loss').textContent;
        const wht = document.getElementById('sum-wht').textContent;

        let text = `CROSS-BORDER PAYOUT BREAKDOWN\n-------------------\nGross Invoice: ${gross}\nGateway Fee: ${gateway}\nFX Markup Loss: ${fx}\nWithholding Tax: ${wht}\n-------------------\nNet Bank Payout: ${sym}${net}\nCalculated via nogire.com`;

        navigator.clipboard.writeText(text).then(() => {
            const btn = document.getElementById('copy-btn-text');
            btn.textContent = 'Copied Breakdown!';
            setTimeout(() => btn.textContent = 'Copy Financial Breakdown', 2000);
        });
    }

    document.addEventListener('DOMContentLoaded', calcFX);
</script>

<?php
include_once 'footer.php';
?>