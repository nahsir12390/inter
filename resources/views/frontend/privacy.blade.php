@extends('layouts.frontend.app')

@section('title', $siteTitle)

@section('content')
<!-- Hero -->
<section class="relative bg-gradient-to-r from-primary-pink to-secondary-pink text-white py-16 md:py-20">
    <div class="container mx-auto px-4 text-center">
        <h1 class="text-4xl md:text-5xl font-bold mb-4">Privacy Policy</h1>
        <p class="text-xl max-w-3xl mx-auto">How we collect, use, and protect your personal information</p>
    </div>
</section>

<!-- Content -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto">
            <!-- Last Updated -->
            <div class="bg-gray-50 rounded-xl p-6 mb-8">
                <div class="flex items-center">
                    <i class="bi bi-shield-check text-primary-pink text-2xl mr-3"></i>
                    <div>
                        <p class="text-gray-800"><strong>Effective Date:</strong> {{ date('F j, Y') }}</p>
                        <p class="text-gray-600 text-sm mt-1">We are committed to protecting your privacy and personal information.</p>
                    </div>
                </div>
            </div>
            
            <!-- Introduction -->
            <div class="mb-12">
                <h2 class="text-2xl font-bold text-gray-800 mb-4">Our Commitment to Your Privacy</h2>
                <p class="text-gray-600 mb-4">
                    At {{ $storeName }}, we take your privacy seriously. This Privacy Policy explains how we collect, use, disclose, and safeguard your information when you visit our website or make a purchase.
                </p>
                <p class="text-gray-600">
                    By using our website, you consent to the data practices described in this policy. If you do not agree with the terms of this policy, please do not access the site.
                </p>
            </div>
            
            <!-- Information We Collect -->
            <div class="mb-12">
                <h2 class="text-2xl font-bold text-gray-800 mb-4">Information We Collect</h2>
                
                <div class="mb-6">
                    <h3 class="text-xl font-semibold text-gray-800 mb-3">Personal Information</h3>
                    <p class="text-gray-600 mb-4">We collect personal information that you voluntarily provide to us when you:</p>
                    <ul class="list-disc pl-5 text-gray-600 mb-4 space-y-2">
                        <li>Place an order on our website</li>
                        <li>Create an account</li>
                        <li>Subscribe to our newsletter</li>
                        <li>Contact customer support</li>
                        <li>Participate in promotions or surveys</li>
                    </ul>
                    <p class="text-gray-600">
                        This information may include your name, email address, phone number, shipping address, billing address, and payment information.
                    </p>
                </div>
                
                <div class="mb-6">
                    <h3 class="text-xl font-semibold text-gray-800 mb-3">Automatically Collected Information</h3>
                    <p class="text-gray-600 mb-4">When you visit our website, we automatically collect certain information about your device and browsing activities:</p>
                    <ul class="list-disc pl-5 text-gray-600 mb-4 space-y-2">
                        <li>IP address and location data</li>
                        <li>Browser type and version</li>
                        <li>Operating system</li>
                        <li>Pages viewed and time spent</li>
                        <li>Referring website addresses</li>
                        <li>Device identifiers</li>
                    </ul>
                </div>
                
                <div class="mb-6">
                    <h3 class="text-xl font-semibold text-gray-800 mb-3">Payment Information</h3>
                    <p class="text-gray-600">
                        All payments are processed through secure third-party payment processors (Paystack). We do not store your credit card details on our servers. Payment information is encrypted and processed according to PCI-DSS standards.
                    </p>
                </div>
            </div>
            
            <!-- How We Use Your Information -->
            <div class="mb-12">
                <h2 class="text-2xl font-bold text-gray-800 mb-4">How We Use Your Information</h2>
                <p class="text-gray-600 mb-4">We use the information we collect for various purposes:</p>
                
                <div class="grid md:grid-cols-2 gap-6">
                    <div class="bg-gray-50 p-6 rounded-lg">
                        <div class="w-12 h-12 rounded-full bg-primary-pink text-white flex items-center justify-center mb-4">
                            <i class="bi bi-cart-check"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-800 mb-2">Order Processing</h3>
                        <p class="text-gray-600 text-sm">To process and fulfill your orders, send order confirmations, and provide customer support.</p>
                    </div>
                    
                    <div class="bg-gray-50 p-6 rounded-lg">
                        <div class="w-12 h-12 rounded-full bg-teal text-white flex items-center justify-center mb-4">
                            <i class="bi bi-truck"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-800 mb-2">Shipping & Delivery</h3>
                        <p class="text-gray-600 text-sm">To arrange shipping, provide tracking information, and coordinate deliveries.</p>
                    </div>
                    
                    <div class="bg-gray-50 p-6 rounded-lg">
                        <div class="w-12 h-12 rounded-full bg-purple text-white flex items-center justify-center mb-4">
                            <i class="bi bi-chat-dots"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-800 mb-2">Customer Support</h3>
                        <p class="text-gray-600 text-sm">To respond to your inquiries, provide technical support, and resolve issues.</p>
                    </div>
                    
                    <div class="bg-gray-50 p-6 rounded-lg">
                        <div class="w-12 h-12 rounded-full bg-blue text-white flex items-center justify-center mb-4">
                            <i class="bi bi-envelope"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-800 mb-2">Marketing & Updates</h3>
                        <p class="text-gray-600 text-sm">To send promotional emails, newsletters, and updates (with your consent).</p>
                    </div>
                    
                    <div class="bg-gray-50 p-6 rounded-lg">
                        <div class="w-12 h-12 rounded-full bg-amber-500 text-white flex items-center justify-center mb-4">
                            <i class="bi bi-bar-chart"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-800 mb-2">Analytics & Improvement</h3>
                        <p class="text-gray-600 text-sm">To analyze website usage, improve our services, and develop new features.</p>
                    </div>
                    
                    <div class="bg-gray-50 p-6 rounded-lg">
                        <div class="w-12 h-12 rounded-full bg-green-500 text-white flex items-center justify-center mb-4">
                            <i class="bi bi-shield-lock"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-800 mb-2">Security & Fraud Prevention</h3>
                        <p class="text-gray-600 text-sm">To detect and prevent fraud, abuse, and unauthorized activities.</p>
                    </div>
                </div>
            </div>
            
            <!-- Information Sharing -->
            <div class="mb-12">
                <h2 class="text-2xl font-bold text-gray-800 mb-4">Information Sharing and Disclosure</h2>
                
                <div class="mb-6">
                    <h3 class="text-xl font-semibold text-gray-800 mb-3">Service Providers</h3>
                    <p class="text-gray-600 mb-4">
                        We may share your information with trusted third-party service providers who assist us in operating our website, conducting our business, or servicing you, such as:
                    </p>
                    <ul class="list-disc pl-5 text-gray-600 mb-4 space-y-2">
                        <li>Payment processors (Paystack)</li>
                        <li>Shipping and delivery companies</li>
                        <li>Email service providers</li>
                        <li>Analytics providers</li>
                        <li>Customer support platforms</li>
                    </ul>
                    <p class="text-gray-600">
                        These third parties have access to your personal information only to perform specific tasks on our behalf and are obligated not to disclose or use it for any other purpose.
                    </p>
                </div>
                
                <div class="mb-6">
                    <h3 class="text-xl font-semibold text-gray-800 mb-3">Legal Requirements</h3>
                    <p class="text-gray-600">
                        We may disclose your information if required to do so by law or in response to valid requests by public authorities (e.g., court orders, government agencies).
                    </p>
                </div>
                
                <div class="mb-6">
                    <h3 class="text-xl font-semibold text-gray-800 mb-3">Business Transfers</h3>
                    <p class="text-gray-600">
                        In the event of a merger, acquisition, or sale of all or a portion of our assets, your personal information may be transferred as part of that transaction.
                    </p>
                </div>
            </div>
            
            <!-- Data Security -->
            <div class="mb-12">
                <h2 class="text-2xl font-bold text-gray-800 mb-4">Data Security</h2>
                <div class="bg-gradient-to-r from-blue-50 to-teal-50 rounded-xl p-6">
                    <div class="flex items-start">
                        <i class="bi bi-lock text-2xl text-blue mr-4 mt-1"></i>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800 mb-2">We Implement Security Measures</h3>
                            <p class="text-gray-600 mb-4">
                                We implement appropriate technical and organizational security measures designed to protect your personal information against accidental or unlawful destruction, loss, alteration, unauthorized disclosure, or access.
                            </p>
                            <ul class="list-disc pl-5 text-gray-600 space-y-2">
                                <li>SSL encryption for data transmission</li>
                                <li>Secure payment processing</li>
                                <li>Regular security assessments</li>
                                <li>Access controls and authentication</li>
                                <li>Data backup and recovery procedures</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <p class="text-gray-600 mt-4">
                    While we strive to use commercially acceptable means to protect your personal information, no method of transmission over the Internet or electronic storage is 100% secure. We cannot guarantee absolute security.
                </p>
            </div>
            
            <!-- Your Rights -->
            <div class="mb-12">
                <h2 class="text-2xl font-bold text-gray-800 mb-4">Your Rights and Choices</h2>
                
                <div class="grid md:grid-cols-2 gap-6">
                    <div class="border border-gray-200 rounded-lg p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-3">Access and Correction</h3>
                        <p class="text-gray-600 text-sm">
                            You have the right to access and update your personal information. You can do this by logging into your account or contacting us.
                        </p>
                    </div>
                    
                    <div class="border border-gray-200 rounded-lg p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-3">Data Deletion</h3>
                        <p class="text-gray-600 text-sm">
                            You may request deletion of your personal information, subject to certain legal obligations we may have to retain data.
                        </p>
                    </div>
                    
                    <div class="border border-gray-200 rounded-lg p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-3">Marketing Preferences</h3>
                        <p class="text-gray-600 text-sm">
                            You can opt-out of marketing communications at any time by clicking the "unsubscribe" link in our emails or contacting us.
                        </p>
                    </div>
                    
                    <div class="border border-gray-200 rounded-lg p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-3">Cookies and Tracking</h3>
                        <p class="text-gray-600 text-sm">
                            Most web browsers accept cookies by default. You can adjust your browser settings to refuse cookies or alert you when cookies are being sent.
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- International Data Transfers -->
            <div class="mb-12">
                <h2 class="text-2xl font-bold text-gray-800 mb-4">International Data Transfers</h2>
                <div class="bg-gray-50 rounded-lg p-6">
                    <div class="flex items-start">
                        <i class="bi bi-globe text-2xl text-primary-pink mr-4 mt-1"></i>
                        <div>
                            <p class="text-gray-600 mb-4">
                                Your information may be transferred to — and maintained on — computers located outside of your country where data protection laws may differ.
                            </p>
                            <p class="text-gray-600">
                                We take steps to ensure that your data is treated securely and in accordance with this Privacy Policy regardless of where it is processed or stored.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Children's Privacy -->
            <div class="mb-12">
                <h2 class="text-2xl font-bold text-gray-800 mb-4">Children's Privacy</h2>
                <div class="bg-gradient-to-r from-pink-50 to-purple-50 rounded-xl p-6">
                    <div class="flex items-start">
                        <i class="bi bi-emoji-smile text-2xl text-purple mr-4 mt-1"></i>
                        <div>
                            <p class="text-gray-600">
                                Our website is not intended for children under the age of 13. We do not knowingly collect personal information from children under 13. If you are a parent or guardian and believe your child has provided us with personal information, please contact us immediately.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Changes to Privacy Policy -->
            <div class="mb-12">
                <h2 class="text-2xl font-bold text-gray-800 mb-4">Changes to This Privacy Policy</h2>
                <p class="text-gray-600 mb-4">
                    We may update this Privacy Policy from time to time. We will notify you of any changes by posting the new Privacy Policy on this page and updating the "Effective Date" at the top.
                </p>
                <p class="text-gray-600">
                    We encourage you to review this Privacy Policy periodically for any changes. Changes to this Privacy Policy are effective when they are posted on this page.
                </p>
            </div>
            
            <!-- Contact Information -->
            <div class="mb-12">
                <h2 class="text-2xl font-bold text-gray-800 mb-4">Contact Us</h2>
                <p class="text-gray-600 mb-6">
                    If you have any questions about this Privacy Policy, please contact us:
                </p>
                
                <div class="grid md:grid-cols-3 gap-6">
                    <div class="text-center p-6 border border-gray-200 rounded-lg">
                        <i class="bi bi-envelope text-3xl text-primary-pink mb-4"></i>
                        <h3 class="font-semibold text-gray-800 mb-2">Email</h3>
                        <p class="text-gray-600">{{ $storeEmail }}</p>
                    </div>
                    
                    <div class="text-center p-6 border border-gray-200 rounded-lg">
                        <i class="bi bi-telephone text-3xl text-teal mb-4"></i>
                        <h3 class="font-semibold text-gray-800 mb-2">Phone</h3>
                        <p class="text-gray-600">{{ $storePhone }}</p>
                    </div>
                    
                    <div class="text-center p-6 border border-gray-200 rounded-lg">
                        <i class="bi bi-geo-alt text-3xl text-blue mb-4"></i>
                        <h3 class="font-semibold text-gray-800 mb-2">Address</h3>
                        <p class="text-gray-600">{{ $storeAddress }}</p>
                    </div>
                </div>
            </div>
            
            <!-- Acceptance -->
            <div class="mt-12 p-6 border border-gray-200 rounded-xl bg-gray-50">
                <div class="flex items-start">
                    <i class="bi bi-check-circle text-2xl text-green-500 mr-4 mt-1"></i>
                    <div>
                        <h3 class="text-lg font-bold text-gray-800 mb-2">Your Consent</h3>
                        <p class="text-gray-600">
                            By using our website, you hereby consent to our Privacy Policy and agree to its terms.
                        </p>
                        <p class="text-gray-600 mt-2">
                            If you do not agree to this policy, please do not use our website or services.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection