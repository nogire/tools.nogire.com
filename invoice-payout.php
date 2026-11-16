<?php
$current_page = 'invoice';$page_title = "Net Invoice & Fee Payout Calculator | Nogire";
$page_description = "Calculate exact client invoice totals after payment platform processing fees and taxes to receive your target payout in full.";
$custom_schema = '
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebApplication",
  "name": "Invoice Payment & Fee Calculator",
  "url": "https://nogire.com/invoice-payout",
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
        <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
            Net Invoice & Fee Payout Calculator
        </h1>
        <p class="mt-2 text-base text-slate-600">
            Calculate exact client invoice totals after payment platform processing fees and taxes to receive your target payout in full.
        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <!-- Form Inputs -->
        <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 card-shadow">
            <h2 class="text-lg font-bold text-slate-900 mb-6 flex items-center">
                <svg class="w-5 h-5 text-brand-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path></svg>
                Payout Parameters
            </h2>

            <form id="calc-form" class="space-y-6" onsubmit="return false;">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Target Take-Home Amount</label>
                    <div class="relative rounded-xl shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <select id="currency-select" onchange="syncCurrencies(this.value)" class="bg-transparent border-0 text-slate-700 font-bold sm:text-sm focus:ring-0 cursor-pointer pointer-events-auto">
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
                        <input type="number" id="target-amount" step="any" min="0" value="1000" oninput="calculateInvoice()"
                            class="block w-full pl-36 pr-4 py-3.5 border border-slate-300 rounded-xl text-lg font-bold text-slate-900 focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition-all">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Payment Platform Gateway</label>
                    <select id="platform-select" onchange="calculateInvoice()" class="block w-full py-3 px-4 border border-slate-300 rounded-xl font-medium text-slate-800 focus:ring-2 focus:ring-brand-500">
                        <option value="stripe">Stripe Standard (2.9% + $0.30)</option>
                        <option value="paypal">PayPal Merchant (3.49% + $0.49)</option>
                        <option value="upwork">Upwork Freelancer Fee (10.0%)</option>
                        <option value="fiverr">Fiverr Seller Fee (20.0%)</option>
                        <option value="wise">Wise Transfer Fee (0.43% + $0.50)</option>
                        <option value="razorpay">Razorpay Standard (2.0% + GST)</option>
                    </select>
                </div>
            </form>
        </div>

        <!-- Output Display -->
        <div class="lg:col-span-5 space-y-6">
            <div class="bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 rounded-2xl p-6 sm:p-8 text-white card-shadow">
                <span class="text-xs font-bold uppercase tracking-wider text-brand-400 block mb-1">Total Amount To Invoice</span>
                <div class="flex items-baseline space-x-1 my-2">
                    <span class="res-curr text-3xl font-extrabold text-brand-400">$</span>
                    <span id="res-gross" class="text-4xl sm:text-5xl font-black tracking-tight">1,030.18</span>
                </div>
                <p class="text-xs text-slate-400 mt-1">Charge this gross total to receive your target payout in full.</p>
                
                <div class="mt-6 pt-6 border-t border-slate-700/60 space-y-3 text-sm">
                    <div class="flex justify-between items-center text-slate-300">
                        <span>Target Net Payout:</span>
                        <span id="break-net" class="font-bold text-white">$1,000.00</span>
                    </div>
                    <div class="flex justify-between items-center text-slate-300">
                        <span>Platform/Gateway Fee:</span>
                        <span id="break-fee" class="font-bold text-rose-400">+$30.18</span>
                    </div>
                </div>

                <button onclick="copyInvoiceSummary()" class="mt-6 w-full py-3 px-4 bg-brand-600 hover:bg-brand-500 text-white font-bold rounded-xl transition-all shadow-lg flex items-center justify-center space-x-2">
                    <span id="copy-btn-text">Copy Invoice Summary</span>
                </button>
            </div>
        </div>
    </div>
</main>

<!-- Calculator Logic -->
<script>
    let currentSymbol = '$';

    function syncCurrencies(symbol) {
        currentSymbol = symbol;
        document.querySelectorAll('.res-curr').forEach(el => {
            el.textContent = symbol;
        });
        calculateInvoice();
    }

    function calculateInvoice() {
        const target = parseFloat(document.getElementById('target-amount').value) || 0;
        const platform = document.getElementById('platform-select').value;
        let gross = target;

        if (platform === 'stripe') {
            gross = (target + 0.30) / (1 - 0.029);
        } else if (platform === 'paypal') {
            gross = (target + 0.49) / (1 - 0.0349);
        } else if (platform === 'upwork') {
            gross = target / (1 - 0.10);
        } else if (platform === 'fiverr') {
            gross = target / (1 - 0.20);
        } else if (platform === 'wise') {
            gross = (target + 0.50) / (1 - 0.0043);
        } else if (platform === 'razorpay') {
            gross = target / (1 - 0.0236); // 2% + 18% GST
        }

        const fee = gross - target;

        document.getElementById('res-gross').textContent = gross.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        document.getElementById('break-net').textContent = currentSymbol + target.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        document.getElementById('break-fee').textContent = '+' + currentSymbol + fee.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    function copyInvoiceSummary() {
        const gross = document.getElementById('res-gross').textContent;
        const textToCopy = `Invoice Amount: ${currentSymbol}${gross}`;
        navigator.clipboard.writeText(textToCopy).then(() => {
            const btnText = document.getElementById('copy-btn-text');
            btnText.textContent = 'Copied to Clipboard!';
            setTimeout(() => { btnText.textContent = 'Copy Invoice Summary'; }, 2000);
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        calculateInvoice();
    });
</script>

<?php
include_once 'footer.php';
?>