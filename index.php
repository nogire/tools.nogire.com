<?php
// Set custom page meta variables
$page_title = "Nogire | Professional Financial Suite for Freelancers & Agencies";
$page_description = "Nogire offers clean, instant financial tools for freelancers and agencies: project estimators, hourly rate calculators, invoice fee breakdowns, and cross-border tax calculators.";

// Google Structured Data (Schema JSON-LD)
$custom_schema = '
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "Organization",
      "@id": "https://tools.nogire.com/#organization",
      "name": "Nogire",
      "url": "https://tools.nogire.com/",
      "logo": "https://tools.nogire.com/N.WebIcon.png",
      "description": "Nogire provides professional financial tools, calculators, and rate estimators for freelancers, remote workers, and cross-border professionals."
    },
    {
      "@type": "WebSite",
      "@id": "https://tools.nogire.com/#website",
      "url": "https://tools.nogire.com/",
      "name": "Nogire Financial Suite",
      "publisher": {
        "@id": "https://tools.nogire.com/#organization"
      }
    },
    {
      "@type": "ItemList",
      "name": "Nogire Financial Tools & Calculators",
      "description": "A collection of essential financial and estimation calculators built for modern freelancers and agencies.",
      "itemListElement": [
        {
          "@type": "ListItem",
          "position": 1,
          "name": "Fixed Price Project Scope & Proposal Estimator",
          "url": "https://tools.nogire.com/project-estimator"
        },
        {
          "@type": "ListItem",
          "position": 2,
          "name": "Freelance Hourly Rate Calculator",
          "url": "https://tools.nogire.com/hourly-rate"
        },
        {
          "@type": "ListItem",
          "position": 3,
          "name": "Invoice Payout & Payment Fee Calculator",
          "url": "https://tools.nogire.com/invoice-payout"
        },
        {
          "@type": "ListItem",
          "position": 4,
          "name": "Cross-Border FX & Foreign Tax Net Calculator",
          "url": "https://tools.nogire.com/fx-tax-calculator"
        }
      ]
    }
  ]
}
</script>';

// Load global header (includes top navigation buttons across all pages)
include 'header.php';
?>

<!-- Main Landing / Navigation Dashboard Hub -->
<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16 flex-grow w-full">
    
    <!-- Hero Section -->
    <div class="text-center max-w-3xl mx-auto mb-14">
        <div class="inline-flex items-center space-x-2 px-3 py-1 rounded-full bg-slate-100 border border-slate-200 text-slate-600 text-xs font-semibold mb-4">
            <span class="w-2 h-2 rounded-full bg-brand-500 animate-pulse"></span>
            <span>Simple &amp; Free Financial Intelligence</span>
        </div>
        <h1 class="text-3xl sm:text-5xl font-black text-slate-900 tracking-tight leading-tight">
            Financial Calculators for <span class="text-brand-600">Freelancers &amp; Agencies</span>
        </h1>
        <p class="mt-4 text-base sm:text-lg text-slate-600 leading-relaxed max-w-2xl mx-auto">
            Select a specialized tool below to calculate processing fees, minimum billable hourly rates, project estimates, or net foreign exchange payouts.
        </p>
    </div>

    <!-- Tool Selection Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 sm:gap-8">
        
        <!-- Tool 1 Card: Invoice Payout -->
        <a href="https://tools.nogire.com/invoice-payout" class="bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-8 card-shadow card-shadow-hover hover:border-brand-500 transition-all duration-300 group flex flex-col justify-between relative overflow-hidden">
            <div class="absolute top-0 right-0 w-24 h-24 bg-brand-50 rounded-bl-full -mr-6 -mt-6 transition-all group-hover:scale-110 group-hover:bg-brand-100/50"></div>
            
            <div class="relative z-10">
                <div class="w-12 h-12 rounded-xl bg-brand-50 border border-brand-100 flex items-center justify-center text-brand-600 mb-5 group-hover:bg-brand-600 group-hover:text-white group-hover:border-brand-600 transition-all duration-300 shadow-sm">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path></svg>
                </div>
                <div class="flex items-center justify-between mb-2">
                    <h2 class="text-xl font-bold text-slate-900 group-hover:text-brand-600 transition-colors">Invoice Payout Calculator</h2>
                    <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 uppercase tracking-wider">Ready</span>
                </div>
                <p class="text-sm text-slate-600 leading-relaxed">Calculate exact client invoice totals after platform processing fees (Stripe, PayPal, Upwork, Fiverr) to ensure full take-home pay.</p>
            </div>
            
            <div class="mt-8 pt-4 border-t border-slate-100 flex items-center justify-between text-xs font-bold text-brand-600 group-hover:text-brand-700">
                <span>Open Calculator</span>
                <span class="group-hover:translate-x-1.5 transition-transform duration-200">&rarr;</span>
            </div>
        </a>

        <!-- Tool 2 Card: Hourly Rate -->
        <a href="https://tools.nogire.com/hourly-rate" class="bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-8 card-shadow card-shadow-hover hover:border-brand-500 transition-all duration-300 group flex flex-col justify-between relative overflow-hidden">
            <div class="absolute top-0 right-0 w-24 h-24 bg-brand-50 rounded-bl-full -mr-6 -mt-6 transition-all group-hover:scale-110 group-hover:bg-brand-100/50"></div>
            
            <div class="relative z-10">
                <div class="w-12 h-12 rounded-xl bg-brand-50 border border-brand-100 flex items-center justify-center text-brand-600 mb-5 group-hover:bg-brand-600 group-hover:text-white group-hover:border-brand-600 transition-all duration-300 shadow-sm">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div class="flex items-center justify-between mb-2">
                    <h2 class="text-xl font-bold text-slate-900 group-hover:text-brand-600 transition-colors">Hourly Rate Calculator</h2>
                    <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 uppercase tracking-wider">Ready</span>
                </div>
                <p class="text-sm text-slate-600 leading-relaxed">Determine your true minimum and target hourly billable rates factoring in target annual salary goals, overhead expenses, and unbillable admin time.</p>
            </div>
            
            <div class="mt-8 pt-4 border-t border-slate-100 flex items-center justify-between text-xs font-bold text-brand-600 group-hover:text-brand-700">
                <span>Open Calculator</span>
                <span class="group-hover:translate-x-1.5 transition-transform duration-200">&rarr;</span>
            </div>
        </a>

        <!-- Tool 3 Card: Project Estimator -->
        <a href="https://tools.nogire.com/project-estimator" class="bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-8 card-shadow card-shadow-hover hover:border-brand-500 transition-all duration-300 group flex flex-col justify-between relative overflow-hidden">
            <div class="absolute top-0 right-0 w-24 h-24 bg-brand-50 rounded-bl-full -mr-6 -mt-6 transition-all group-hover:scale-110 group-hover:bg-brand-100/50"></div>
            
            <div class="relative z-10">
                <div class="w-12 h-12 rounded-xl bg-brand-50 border border-brand-100 flex items-center justify-center text-brand-600 mb-5 group-hover:bg-brand-600 group-hover:text-white group-hover:border-brand-600 transition-all duration-300 shadow-sm">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                </div>
                <div class="flex items-center justify-between mb-2">
                    <h2 class="text-xl font-bold text-slate-900 group-hover:text-brand-600 transition-colors">Project &amp; Retainer Estimator</h2>
                    <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 uppercase tracking-wider">Ready</span>
                </div>
                <p class="text-sm text-slate-600 leading-relaxed">Quote fixed-price projects with built-in scope risk buffers, contingency margins, and monthly retainer structures.</p>
            </div>
            
            <div class="mt-8 pt-4 border-t border-slate-100 flex items-center justify-between text-xs font-bold text-brand-600 group-hover:text-brand-700">
                <span>Open Calculator</span>
                <span class="group-hover:translate-x-1.5 transition-transform duration-200">&rarr;</span>
            </div>
        </a>

        <!-- Tool 4 Card: FX & Tax Net -->
        <a href="https://tools.nogire.com/fx-tax-calculator" class="bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-8 card-shadow card-shadow-hover hover:border-brand-500 transition-all duration-300 group flex flex-col justify-between relative overflow-hidden">
            <div class="absolute top-0 right-0 w-24 h-24 bg-brand-50 rounded-bl-full -mr-6 -mt-6 transition-all group-hover:scale-110 group-hover:bg-brand-100/50"></div>
            
            <div class="relative z-10">
                <div class="w-12 h-12 rounded-xl bg-brand-50 border border-brand-100 flex items-center justify-center text-brand-600 mb-5 group-hover:bg-brand-600 group-hover:text-white group-hover:border-brand-600 transition-all duration-300 shadow-sm">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5 5 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5 5 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2e2"></path></svg>
                </div>
                <div class="flex items-center justify-between mb-2">
                    <h2 class="text-xl font-bold text-slate-900 group-hover:text-brand-600 transition-colors">FX &amp; Tax Net Engine</h2>
                    <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 uppercase tracking-wider">Ready</span>
                </div>
                <p class="text-sm text-slate-600 leading-relaxed">Compare net incoming payouts across international payment providers (Wise, SWIFT, PayPal) with presumptive tax deductions.</p>
            </div>
            
            <div class="mt-8 pt-4 border-t border-slate-100 flex items-center justify-between text-xs font-bold text-brand-600 group-hover:text-brand-700">
                <span>Open Calculator</span>
                <span class="group-hover:translate-x-1.5 transition-transform duration-200">&rarr;</span>
            </div>
        </a>

    </div>
</main>

<?php 
// Load global footer (includes social media icons across all pages)
include 'footer.php'; 
?>