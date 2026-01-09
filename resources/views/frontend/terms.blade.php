@extends('layouts.frontend.app')

@section('title', $siteTitle)

@section('content')
<!-- Hero -->
<section class="relative bg-gradient-to-r from-primary-pink to-secondary-pink text-white py-16 md:py-20">
    <div class="container mx-auto px-4 text-center">
        <h1 class="text-4xl md:text-5xl font-bold mb-4">Terms & Conditions</h1>
        <p class="text-xl max-w-3xl mx-auto">Please read these terms carefully before using our services</p>
    </div>
</section>

<!-- Content -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto">
            <!-- Last Updated -->
            <div class="bg-gray-50 rounded-xl p-6 mb-8">
                <div class="flex items-center">
                    <i class="bi bi-info-circle text-primary-pink text-2xl mr-3"></i>
                    <div>
                        <p class="text-gray-800"><strong>Last Updated:</strong> {{ date('F j, Y') }}</p>
                        <p class="text-gray-600 text-sm mt-1">These terms may be updated periodically. Please check back regularly.</p>
                    </div>
                </div>
            </div>
            
            <!-- Table of Contents -->
            <div class="mb-12">
                <h2 class="text-2xl font-bold text-gray-800 mb-6">Table of Contents</h2>
                <div class="bg-gray-50 rounded-lg p-6">
                    <ol class="list-decimal pl-5 space-y-2">
                        <li><a href="#acceptance" class="text-primary-pink hover:underline">Acceptance of Terms</a></li>
                        <li><a href="#account" class="text-primary-pink hover:underline">Account Registration</a></li>
                        <li><a href="#orders" class="text-primary-pink hover:underline">Orders and Payments</a></li>
                        <li><a href="#shipping" class="text-primary-pink hover:underline">Shipping and Delivery</a></li>
                        <li><a href="#returns" class="text-primary-pink hover:underline">Returns and Refunds</a></li>
                        <li><a href="#intellectual" class="text-primary-pink hover:underline">Intellectual Property</a></li>
                        <li><a href="#liability" class="text-primary-pink hover:underline">Limitation of Liability</a></li>
                        <li><a href="#changes" class="text-primary-pink hover:underline">Changes to Terms</a></li>
                        <li><a href="#contact" class="text-primary-pink hover:underline">Contact Information</a></li>
                    </ol>
                </div>
            </div>
            
            <!-- Terms Content -->
            <div class="prose prose-lg max-w-none">
                <!-- Section 1 -->
                <div id="acceptance" class="mb-12 scroll-mt-24">
                    <h2 class="text-2xl font-bold text-gray-800 mb-4">1. Acceptance of Terms</h2>
                    <p class="text-gray-600 mb-4">
                        By accessing and using the {{ $storeName }} website ("the Site"), you agree to be bound by these Terms and Conditions ("Terms"). If you do not agree to these Terms, please do not use our Site or services.
                    </p>
                    <p class="text-gray-600 mb-4">
                        These Terms constitute a legally binding agreement between you ("Customer", "User", "You") and {{ $storeName }} ("we", "us", "our", "Company").
                    </p>
                    <p class="text-gray-600">
                        We reserve the right to modify these Terms at any time. Continued use of the Site after changes constitutes acceptance of the modified Terms.
                    </p>
                </div>
                
                <!-- Section 2 -->
                <div id="account" class="mb-12 scroll-mt-24">
                    <h2 class="text-2xl font-bold text-gray-800 mb-4">2. Account Registration</h2>
                    <p class="text-gray-600 mb-4">
                        While you can browse and purchase products without registration, certain features may require account creation. When you create an account, you agree to:
                    </p>
                    <ul class="list-disc pl-5 text-gray-600 mb-4 space-y-2">
                        <li>Provide accurate, current, and complete information</li>
                        <li>Maintain and promptly update your account information</li>
                        <li>Maintain the security of your password and account</li>
                        <li>Accept responsibility for all activities under your account</li>
                        <li>Notify us immediately of any unauthorized use of your account</li>
                    </ul>
                    <p class="text-gray-600">
                        We reserve the right to suspend or terminate accounts that violate these Terms or engage in fraudulent activities.
                    </p>
                </div>
                
                <!-- Section 3 -->
                <div id="orders" class="mb-12 scroll-mt-24">
                    <h2 class="text-2xl font-bold text-gray-800 mb-4">3. Orders and Payments</h2>
                    <p class="text-gray-600 mb-4">
                        All orders are subject to acceptance and availability. We reserve the right to refuse or cancel any order for any reason, including:
                    </p>
                    <ul class="list-disc pl-5 text-gray-600 mb-4 space-y-2">
                        <li>Product unavailability</li>
                        <li>Errors in product or pricing information</li>
                        <li>Suspected fraudulent activity</li>
                        <li>Violation of our policies</li>
                    </ul>
                    <p class="text-gray-600 mb-4">
                        <strong>Payment Terms:</strong> All payments are processed through secure payment gateways. We accept various payment methods as displayed at checkout. Prices are in USD unless otherwise stated and include applicable taxes unless indicated otherwise.
                    </p>
                    <p class="text-gray-600">
                        <strong>Order Confirmation:</strong> You will receive an order confirmation email once your payment is successfully processed. This email serves as proof of purchase.
                    </p>
                </div>
                
                <!-- Section 4 -->
                <div id="shipping" class="mb-12 scroll-mt-24">
                    <h2 class="text-2xl font-bold text-gray-800 mb-4">4. Shipping and Delivery</h2>
                    <p class="text-gray-600 mb-4">
                        We ship products worldwide to the address you provide during checkout. Please ensure your shipping address is accurate and complete.
                    </p>
                    <p class="text-gray-600 mb-4">
                        <strong>Shipping Times:</strong> Delivery times vary based on destination and shipping method selected. Estimated delivery times are provided at checkout and in your order confirmation.
                    </p>
                    <p class="text-gray-600 mb-4">
                        <strong>Shipping Costs:</strong> Shipping costs are calculated based on weight, dimensions, destination, and shipping method. These costs are displayed at checkout before payment.
                    </p>
                    <p class="text-gray-600 mb-4">
                        <strong>Delivery Issues:</strong> If you experience delivery issues, please contact us immediately. We will work with our shipping partners to resolve any problems.
                    </p>
                    <p class="text-gray-600">
                        <strong>Customs and Duties:</strong> International shipments may be subject to customs duties, taxes, or fees imposed by the destination country. These charges are the responsibility of the recipient.
                    </p>
                </div>
                
                <!-- Section 5 -->
                <div id="returns" class="mb-12 scroll-mt-24">
                    <h2 class="text-2xl font-bold text-gray-800 mb-4">5. Returns and Refunds</h2>
                    <p class="text-gray-600 mb-4">
                        We want you to be completely satisfied with your purchase. If you're not happy, please review our return policy:
                    </p>
                    <ul class="list-disc pl-5 text-gray-600 mb-4 space-y-2">
                        <li><strong>Return Window:</strong> 14 days from delivery date</li>
                        <li><strong>Condition:</strong> Items must be unused, in original packaging with tags attached</li>
                        <li><strong>Proof of Purchase:</strong> Original receipt or order confirmation required</li>
                        <li><strong>Return Process:</strong> Contact customer service for return authorization</li>
                        <li><strong>Refund Method:</strong> Refunds issued to original payment method</li>
                        <li><strong>Processing Time:</strong> 5-10 business days after receiving returned item</li>
                    </ul>
                    <p class="text-gray-600">
                        Certain items are non-returnable for hygiene or safety reasons (e.g., personal care items, perishable goods). Sale items may have different return conditions.
                    </p>
                </div>
                
                <!-- Section 6 -->
                <div id="intellectual" class="mb-12 scroll-mt-24">
                    <h2 class="text-2xl font-bold text-gray-800 mb-4">6. Intellectual Property</h2>
                    <p class="text-gray-600 mb-4">
                        All content on this Site, including text, graphics, logos, images, and software, is the property of {{ $storeName }} or its content suppliers and protected by international copyright laws.
                    </p>
                    <p class="text-gray-600 mb-4">
                        You may not:
                    </p>
                    <ul class="list-disc pl-5 text-gray-600 mb-4 space-y-2">
                        <li>Reproduce, distribute, or modify any content without our permission</li>
                        <li>Use our trademarks, logos, or branding without authorization</li>
                        <li>Use automated systems to extract data from our Site</li>
                        <li>Create derivative works based on our content</li>
                    </ul>
                    <p class="text-gray-600">
                        Product images are for illustrative purposes only. Actual products may vary slightly in color or appearance.
                    </p>
                </div>
                
                <!-- Section 7 -->
                <div id="liability" class="mb-12 scroll-mt-24">
                    <h2 class="text-2xl font-bold text-gray-800 mb-4">7. Limitation of Liability</h2>
                    <p class="text-gray-600 mb-4">
                        To the maximum extent permitted by law, {{ $storeName }} shall not be liable for:
                    </p>
                    <ul class="list-disc pl-5 text-gray-600 mb-4 space-y-2">
                        <li>Any indirect, incidental, or consequential damages</li>
                        <li>Loss of profits, data, or business opportunities</li>
                        <li>Damages resulting from delays or failures in performance</li>
                        <li>Issues caused by third-party service providers</li>
                        <li>Inaccuracies in product descriptions or pricing</li>
                    </ul>
                    <p class="text-gray-600 mb-4">
                        Our total liability for any claim shall not exceed the purchase price of the product in question.
                    </p>
                    <p class="text-gray-600">
                        We make no warranties, express or implied, regarding the products beyond those provided by the manufacturer.
                    </p>
                </div>
                
                <!-- Section 8 -->
                <div id="changes" class="mb-12 scroll-mt-24">
                    <h2 class="text-2xl font-bold text-gray-800 mb-4">8. Changes to Terms</h2>
                    <p class="text-gray-600 mb-4">
                        We reserve the right to modify these Terms at any time. Changes will be effective immediately upon posting to the Site.
                    </p>
                    <p class="text-gray-600 mb-4">
                        It is your responsibility to review these Terms periodically. Your continued use of the Site after changes constitutes acceptance of the modified Terms.
                    </p>
                    <p class="text-gray-600">
                        Material changes to these Terms that affect your rights will be communicated via email or prominent notice on our Site.
                    </p>
                </div>
                
                <!-- Section 9 -->
                <div id="contact" class="mb-12 scroll-mt-24">
                    <h2 class="text-2xl font-bold text-gray-800 mb-4">9. Contact Information</h2>
                    <p class="text-gray-600 mb-4">
                        If you have any questions about these Terms and Conditions, please contact us:
                    </p>
                    <div class="bg-gray-50 rounded-lg p-6">
                        <div class="space-y-4">
                            <div class="flex items-start">
                                <i class="bi bi-envelope text-primary-pink text-xl mr-3 mt-1"></i>
                                <div>
                                    <h4 class="font-medium text-gray-800">Email</h4>
                                    <p class="text-gray-600">{{ $storeEmail }}</p>
                                </div>
                            </div>
                            <div class="flex items-start">
                                <i class="bi bi-telephone text-primary-pink text-xl mr-3 mt-1"></i>
                                <div>
                                    <h4 class="font-medium text-gray-800">Phone</h4>
                                    <p class="text-gray-600">{{ $storePhone }}</p>
                                </div>
                            </div>
                            <div class="flex items-start">
                                <i class="bi bi-geo-alt text-primary-pink text-xl mr-3 mt-1"></i>
                                <div>
                                    <h4 class="font-medium text-gray-800">Address</h4>
                                    <p class="text-gray-600">{{ $storeAddress }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Acceptance Confirmation -->
            <div class="mt-12 p-6 border border-gray-200 rounded-xl bg-gray-50">
                <div class="flex items-start">
                    <i class="bi bi-shield-check text-2xl text-primary-pink mr-4 mt-1"></i>
                    <div>
                        <h3 class="text-lg font-bold text-gray-800 mb-2">Your Acceptance</h3>
                        <p class="text-gray-600">
                            By using our website and services, you acknowledge that you have read, understood, and agree to be bound by these Terms and Conditions.
                        </p>
                        <p class="text-gray-600 mt-2">
                            If you do not agree to these terms, please discontinue use of our website and services immediately.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('styles')
<style>
    .prose h2 {
        margin-top: 2rem;
        margin-bottom: 1rem;
    }
    
    .prose ul {
        margin-top: 0.5rem;
        margin-bottom: 1rem;
    }
    
    .prose p {
        margin-bottom: 1rem;
    }
</style>
@endpush

@push('scripts')
<script>
    $(document).ready(function() {
        // Smooth scroll for table of contents links
        $('a[href^="#"]').on('click', function(e) {
            e.preventDefault();
            const target = $(this).attr('href');
            if (target !== '#') {
                $('html, body').animate({
                    scrollTop: $(target).offset().top - 100
                }, 500);
            }
        });
        
        // Highlight current section in TOC
        const sections = $('.scroll-mt-24');
        const navLinks = $('a[href^="#"]');
        
        $(window).scroll(function() {
            let current = '';
            
            sections.each(function() {
                const sectionTop = $(this).offset().top;
                if ($(window).scrollTop() >= sectionTop - 150) {
                    current = $(this).attr('id');
                }
            });
            
            navLinks.removeClass('font-bold text-dark-pink');
            navLinks.filter('[href="#' + current + '"]').addClass('font-bold text-dark-pink');
        });
    });
</script>
@endpush