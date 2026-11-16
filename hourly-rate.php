<?php
$current_page = 'hourly';$page_title = "Hourly Rate Calculator | Nogire Financial Suite";
$page_description = "Calculate your true minimum and recommended hourly rate based on desired annual take-home, overhead expenses, and unbillable admin time.";
$custom_schema = '
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebApplication",
  "name": "Freelance Hourly Rate Calculator",
  "url": "https://nogire.com/hourly-rate",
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
            Freelance Hourly Rate Calculator
        </h1>
        <p class="mt-2 text-base text-slate-600">
            Calculate your true minimum and recommended hourly rate based on desired annual take-home, overhead expenses, and unbillable admin time.
        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        <!-- Form Inputs -->
        <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 card-shadow space-y-6">
            <h2 class="text-lg font-bold text-slate-900 flex items-center">
                <svg class="w-5 h-5 text-brand-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                Financial Target Parameters
            </h2>

            <form id="hourly-form" onsubmit="return false;" class="space-y-5">
                
                <!-- Currency Selector -->
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Preferred Currency</label>
                    <select id="currency-select" onchange="syncCurrencies(this.value)" class="block w-full py-3 px-4 border border-slate-300 rounded-xl font-bold text-slate-800 focus:ring-2 focus:ring-brand-500 focus:border-brand-500">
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

                <!-- Target Net Salary -->
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Target Annual Net Salary (Take-Home)</label>
                    <div class="relative rounded-xl shadow-sm">
                        <span class="res-curr absolute inset-y-0 left-0 pl-3.5 flex items-center font-bold text-slate-500">$</span>
                        <input type="number" id="hr-annual-salary" value="60000" step="any" min="0" oninput="calculateHourlyRate()" class="w-full pl-10 pr-4 py-3 border border-slate-300 rounded-xl font-bold text-slate-900 focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition-all">
                    </div>
                </div>

                <!-- Annual Business Expenses -->
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Annual Business Expenses (Software, Gear, Hosting)</label>
                    <div class="relative rounded-xl shadow-sm">
                        <span class="res-curr absolute inset-y-0 left-0 pl-3.5 flex items-center font-bold text-slate-500">$</span>
                        <input type="number" id="hr-annual-expenses" value="6000" step="any" min="0" oninput="calculateHourlyRate()" class="w-full pl-10 pr-4 py-3 border border-slate-300 rounded-xl font-bold text-slate-900 focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition-all">
                    </div>
                </div>

                <!-- Weeks & Hours -->
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Working Weeks / Year</label>
                        <input type="number" id="hr-weeks" value="48" min="1" max="52" oninput="calculateHourlyRate()" class="w-full p-3 border border-slate-300 rounded-xl font-bold text-slate-900 focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition-all">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Weekly Target Hours</label>
                        <input type="number" id="hr-hours-week" value="40" min="1" max="168" oninput="calculateHourlyRate()" class="w-full p-3 border border-slate-300 rounded-xl font-bold text-slate-900 focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition-all">
                    </div>
                </div>

                <!-- Unbillable Ratio Slider -->
                <div>
                    <div class="flex justify-between text-sm font-semibold text-slate-700 mb-1">
                        <span>Unbillable Time Ratio (Admin, Sales, Communication)</span>
                        <span id="hr-unbillable-val" class="text-brand-600 font-bold">25%</span>
                    </div>
                    <input type="range" id="hr-unbillable" min="5" max="50" value="25" oninput="calculateHourlyRate()" class="w-full h-2 bg-slate-200 rounded-lg appearance-none cursor-pointer accent-brand-600">
                </div>

            </form>
        </div>

        <!-- Output Display Side -->
        <div class="lg:col-span-5 space-y-6">
            <div class="bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 rounded-2xl p-6 sm:p-8 text-white card-shadow">
                <span class="text-xs font-bold uppercase tracking-wider text-brand-400 block mb-1">Target Recommended Rate</span>
                <div class="flex items-baseline space-x-1 my-2">
                    <span class="res-curr text-3xl font-extrabold text-brand-400">$</span>
                    <span id="hr-safe-rate" class="text-4xl sm:text-5xl font-black tracking-tight">57.29</span>
                    <span class="text-slate-400 text-sm font-medium">/ hr</span>
                </div>
                <p class="text-xs text-slate-400 mt-1">Includes a 20% safe buffer for slow seasons and unbilled scope.</p>

                <div class="mt-6 pt-6 border-t border-slate-700/60 space-y-3 text-sm">
                    <div class="flex justify-between items-center text-slate-300">
                        <span>Absolute Minimum Rate:</span>
                        <span id="hr-min-rate" class="font-bold text-white">$45.83 / hr</span>
                    </div>
                    <div class="flex justify-between items-center text-slate-300">
                        <span>Billable Hours / Year:</span>
                        <span id="hr-billable-hours" class="font-bold text-slate-200">1,440 hrs</span>
                    </div>
                    <div class="flex justify-between items-center text-slate-300">
                        <span>Gross Target Billings:</span>
                        <span id="hr-gross-revenue" class="font-bold text-brand-400">$66,000.00</span>
                    </div>
                </div>

                <button onclick="copyRateSummary()" class="mt-6 w-full py-3 px-4 bg-brand-600 hover:bg-brand-500 text-white font-bold rounded-xl transition-all shadow-lg flex items-center justify-center space-x-2">
                    <span id="copy-btn-text">Copy Rate Breakup</span>
                </button>
            </div>
        </div>

    </div>

</main>

<script>
    let currentCurrencySymbol = '$';

    function syncCurrencies(symbol) {
        currentCurrencySymbol = symbol;
        document.querySelectorAll('.res-curr').forEach(el => el.textContent = symbol);
        calculateHourlyRate();
    }

    function calculateHourlyRate() {
        const annualSalary = parseFloat(document.getElementById('hr-annual-salary').value) || 0;
        const annualExpenses = parseFloat(document.getElementById('hr-annual-expenses').value) || 0;
        const weeks = parseFloat(document.getElementById('hr-weeks').value) || 1;
        const weeklyHours = parseFloat(document.getElementById('hr-hours-week').value) || 1;
        const unbillablePct = parseFloat(document.getElementById('hr-unbillable').value) || 0;

        document.getElementById('hr-unbillable-val').textContent = unbillablePct + '%';

        const grossRevenueNeeded = annualSalary + annualExpenses;
        const totalHoursPerYear = weeks * weeklyHours;
        const billableHours = totalHoursPerYear * (1 - (unbillablePct / 100));

        const minRate = billableHours > 0 ? grossRevenueNeeded / billableHours : 0;
        const safeRate = minRate * 1.20;

        document.getElementById('hr-safe-rate').textContent = safeRate.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        document.getElementById('hr-min-rate').textContent = currentCurrencySymbol + minRate.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' / hr';
        document.getElementById('hr-billable-hours').textContent = Math.round(billableHours).toLocaleString('en-US') + ' hrs';
        document.getElementById('hr-gross-revenue').textContent = currentCurrencySymbol + grossRevenueNeeded.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    function copyRateSummary() {
        const safeRate = document.getElementById('hr-safe-rate').textContent;
        const minRate = document.getElementById('hr-min-rate').textContent;
        const gross = document.getElementById('hr-gross-revenue').textContent;
        const textToCopy = `Freelance Rate Summary:\n- Recommended Rate: ${currentCurrencySymbol}${safeRate}/hr\n- Absolute Minimum Rate: ${minRate}\n- Target Annual Billings: ${gross}\nCalculated via nogire.com`;
        
        navigator.clipboard.writeText(textToCopy).then(() => {
            const btnText = document.getElementById('copy-btn-text');
            btnText.textContent = 'Copied to Clipboard!';
            setTimeout(() => { btnText.textContent = 'Copy Rate Breakup'; }, 2000);
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        calculateHourlyRate();
    });
</script>

<?php
include_once 'footer.php';
?>