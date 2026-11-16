<?php
// PHP Form Handling Logic
$formSubmitted = false;
$errorMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = filter_var($_POST['name'] ?? '', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
    $topic = filter_var($_POST['topic'] ?? '', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $message = filter_var($_POST['message'] ?? '', FILTER_SANITIZE_FULL_SPECIAL_CHARS);

    if ($name && $email && $message) {
        $to = "hello@nogire.com";
        $subject = "Nogire Site: " . $topic;
        $body = "Name: $name\nEmail: $email\nTopic: $topic\n\nMessage:\n$message";
        $headers = "From: hello@nogire.com\r\n" .
                   "Reply-To: $email\r\n" .
                   "X-Mailer: PHP/" . phpversion();

        // Send the email
        @mail($to, $subject, $body, $headers);

        $formSubmitted = true;
    } else {
        $errorMessage = 'Please fill in all required fields with a valid email address.';
    }
}

$current_page = 'connect';
$page_title = "Connect & Support | Nogire Financial Suite";
$page_description = "Get in touch with the Nogire team. Send feedback, suggest new features or calculators, report bugs, or discuss partnership opportunities.";
$custom_schema = '
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "ContactPage",
  "name": "Nogire Connect & Support",
  "url": "https://nogire.com/connect",
  "description": "Contact page for Nogire Financial Suite users to submit feedback, report bugs, or reach out for partnerships."
}
</script>';

include_once 'header.php';
?>

<!-- Main Content Area -->
<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16 flex-grow w-full">
    
    <!-- Section Title -->
    <div class="text-center max-w-3xl mx-auto mb-12">
        <div class="inline-flex items-center space-x-2 px-3 py-1 rounded-full bg-slate-100 border border-slate-200 text-slate-600 text-xs font-semibold mb-4">
            <span class="w-2 h-2 rounded-full bg-brand-500"></span>
            <span>We Read Every Message</span>
        </div>
        <h1 class="text-3xl sm:text-5xl font-black text-slate-900 tracking-tight leading-tight">
            Connect with <span class="text-brand-600">Nogire</span>
        </h1>
        <p class="mt-4 text-base sm:text-lg text-slate-600 leading-relaxed max-w-2xl mx-auto">
            Have feedback on our calculators, want to suggest a new tool, or spot a formula issue? Reach out directly—we’re building this for you.
        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        <!-- Left Info Panel: Contact Cards & Email Details -->
        <div class="lg:col-span-5 space-y-6">
            
            <!-- Email Direct Card -->
            <div class="bg-white rounded-2xl border border-slate-200/80 p-6 card-shadow">
                <div class="w-10 h-10 rounded-xl bg-brand-50 border border-brand-100 flex items-center justify-center text-brand-600 mb-4">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 002-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                </div>
                <h3 class="text-base font-bold text-slate-900">Direct Email</h3>
                <p class="text-xs text-slate-500 mt-1 mb-3">Prefer sending a direct email from your inbox?</p>
                <a href="mailto:hello@nogire.com" class="text-sm font-bold text-brand-600 hover:text-brand-700 transition-colors inline-flex items-center space-x-1">
                    <span>hello@nogire.com</span>
                    <span>&rarr;</span>
                </a>
            </div>

            <!-- Feature Request / Feedback Card -->
            <div class="bg-white rounded-2xl border border-slate-200/80 p-6 card-shadow">
                <div class="w-10 h-10 rounded-xl bg-brand-50 border border-brand-100 flex items-center justify-center text-brand-600 mb-4">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 01-2 2h-1a2 2 0 01-2-2v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path></svg>
                </div>
                <h3 class="text-base font-bold text-slate-900">Have a Feature Suggestion?</h3>
                <p class="text-xs text-slate-600 mt-1 leading-relaxed">
                    Need a specific regional tax model, dynamic retainer formula, or platform fee structure added? We prioritize new features based on direct user requests.
                </p>
            </div>

            <!-- Fast Response Time Card -->
            <div class="bg-slate-900 text-white rounded-2xl p-6 card-shadow">
                <div class="flex items-center space-x-3 mb-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-brand-400 animate-pulse"></span>
                    <h4 class="text-sm font-bold text-slate-100">Quick Turnaround</h4>
                </div>
                <p class="text-xs text-slate-300 leading-relaxed">
                    We review all feedback and feature inquiries within 24–48 hours.
                </p>
            </div>

        </div>

        <!-- Right Panel: Interactive Contact Form -->
        <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-8 card-shadow">
            
            <?php if ($formSubmitted): ?>
                <!-- Success Notification -->
                <div class="p-6 rounded-xl bg-brand-50 border border-brand-200 text-center">
                    <div class="w-12 h-12 rounded-full bg-brand-500 text-white flex items-center justify-center mx-auto mb-3 font-bold text-xl">✓</div>
                    <h3 class="text-lg font-bold text-brand-900">Message Received!</h3>
                    <p class="text-sm text-brand-700 mt-1">Thank you for reaching out. We will review your feedback and get back to you shortly.</p>
                    <a href="https://nogire.com" class="inline-block mt-4 px-4 py-2 bg-brand-600 text-white rounded-xl text-xs font-bold hover:bg-brand-700 transition-all">Return to Suite</a>
                </div>
            <?php else: ?>

                <?php if ($errorMessage): ?>
                    <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs font-semibold">
                        <?php echo $errorMessage; ?>
                    </div>
                <?php endif; ?>

                <form action="" method="POST" class="space-y-5">
                    
                    <!-- Name & Email Row -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label for="name" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Your Name *</label>
                            <input type="text" id="name" name="name" required placeholder="Alex Rivera" class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-brand-500 focus:bg-white transition-all">
                        </div>
                        <div>
                            <label for="email" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Your Email *</label>
                            <input type="email" id="email" name="email" required placeholder="alex@agency.com" class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-brand-500 focus:bg-white transition-all">
                        </div>
                    </div>

                    <!-- Topic Selector -->
                    <div>
                        <label for="topic" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Topic / Interest</label>
                        <select id="topic" name="topic" class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-brand-500 focus:bg-white transition-all font-medium text-slate-700">
                            <option value="General Feedback">General Feedback</option>
                            <option value="Feature Suggestion">Suggest a New Calculator / Feature</option>
                            <option value="Bug Report">Report a Bug / Formula Issue</option>
                            <option value="Partnership">Partnership / Business Inquiry</option>
                        </select>
                    </div>

                    <!-- Message Field -->
                    <div>
                        <label for="message" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Message / Feedback *</label>
                        <textarea id="message" name="message" rows="5" required placeholder="Tell us how we can improve Nogire or what tools you'd like to see next..." class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-brand-500 focus:bg-white transition-all"></textarea>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="w-full py-3.5 px-6 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-bold text-sm shadow-sm hover:shadow transition-all flex items-center justify-center space-x-2">
                        <span>Send Message</span>
                        <span>&rarr;</span>
                    </button>

                </form>

            <?php endif; ?>

        </div>

    </div>

</main>

<?php
include_once 'footer.php';
?>