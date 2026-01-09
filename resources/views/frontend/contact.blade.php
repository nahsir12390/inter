@extends('layouts.app')

@section('title', 'Contact Us - ' . $settingService->storeName())

@section('content')
<div class="container mx-auto px-4 py-16">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
        <!-- Contact Form -->
        <div>
            <h1 class="text-4xl font-bold text-gray-900 mb-6">Contact Us</h1>
            <p class="text-gray-600 mb-8">
                Have questions or need assistance? We're here to help. 
                Fill out the form below and we'll get back to you as soon as possible.
            </p>

            <form action="#" method="POST" class="space-y-6">
                @csrf
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="name" class="form-label">Your Name *</label>
                        <input type="text" 
                               id="name" 
                               name="name" 
                               required
                               class="form-input"
                               placeholder="John Doe">
                    </div>
                    
                    <div>
                        <label for="email" class="form-label">Email Address *</label>
                        <input type="email" 
                               id="email" 
                               name="email" 
                               required
                               class="form-input"
                               placeholder="john@example.com">
                    </div>
                </div>

                <div>
                    <label for="subject" class="form-label">Subject *</label>
                    <input type="text" 
                           id="subject" 
                           name="subject" 
                           required
                           class="form-input"
                           placeholder="How can we help you?">
                </div>

                <div>
                    <label for="message" class="form-label">Message *</label>
                    <textarea id="message" 
                              name="message" 
                              rows="6"
                              required
                              class="form-input"
                              placeholder="Please provide details about your inquiry..."></textarea>
                </div>

                <button type="submit" 
                        class="w-full btn-pink py-4 text-lg">
                    <i class="fas fa-paper-plane mr-2"></i>Send Message
                </button>
            </form>
        </div>

        <!-- Contact Information -->
        <div>
            <div class="bg-pink-pale rounded-2xl p-8 h-full">
                <h2 class="text-2xl font-bold text-gray-900 mb-8">Get in Touch</h2>
                
                <!-- Contact Details -->
                <div class="space-y-8 mb-8">
                    <div class="flex items-start">
                        <div class="w-12 h-12 bg-pink-primary rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-map-marker-alt text-white"></i>
                        </div>
                        <div class="ml-4">
                            <h3 class="font-semibold text-gray-900 mb-1">Address</h3>
                            <p class="text-gray-600">{{ $storeAddress }}</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start">
                        <div class="w-12 h-12 bg-pink-primary rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-phone text-white"></i>
                        </div>
                        <div class="ml-4">
                            <h3 class="font-semibold text-gray-900 mb-1">Phone</h3>
                            <p class="text-gray-600">{{ $storePhone }}</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start">
                        <div class="w-12 h-12 bg-pink-primary rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-envelope text-white"></i>
                        </div>
                        <div class="ml-4">
                            <h3 class="font-semibold text-gray-900 mb-1">Email</h3>
                            <p class="text-gray-600">{{ $storeEmail }}</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start">
                        <div class="w-12 h-12 bg-green-600 rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="fab fa-whatsapp text-white"></i>
                        </div>
                        <div class="ml-4">
                            <h3 class="font-semibold text-gray-900 mb-1">WhatsApp</h3>
                            <p class="text-gray-600">{{ $whatsappNumber }}</p>
                            <p class="text-sm text-gray-500 mt-1">
                                For order-related inquiries and delivery coordination
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Business Hours -->
                <div class="border-t pt-8">
                    <h3 class="font-semibold text-gray-900 mb-4">Business Hours</h3>
                    <div class="space-y-2">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Monday - Friday</span>
                            <span class="font-medium">9:00 AM - 6:00 PM</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Saturday</span>
                            <span class="font-medium">10:00 AM - 4:00 PM</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Sunday</span>
                            <span class="font-medium text-pink-primary">Closed</span>
                        </div>
                    </div>
                </div>

                <!-- Emergency Contact -->
                <div class="mt-8 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                    <div class="flex items-start">
                        <i class="fas fa-exclamation-triangle text-yellow-600 mt-1 mr-3"></i>
                        <div>
                            <p class="text-sm text-gray-600">
                                <span class="font-medium">For urgent order issues:</span> 
                                Please contact us via WhatsApp for immediate assistance.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- FAQ Section -->
    <div class="mt-16">
        <h2 class="text-3xl font-bold text-center text-gray-900 mb-12">Frequently Asked Questions</h2>
        <div class="max-w-3xl mx-auto">
            <div class="space-y-4">
                <!-- FAQ Item 1 -->
                <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                    <button class="flex justify-between items-center w-full p-6 text-left hover:bg-gray-50 transition-colors"
                            onclick="toggleFAQ(1)">
                        <span class="font-semibold text-gray-900">How does delivery work?</span>
                        <i class="fas fa-chevron-down text-pink-primary transition-transform" id="faq-icon-1"></i>
                    </button>
                    <div class="px-6 pb-6 hidden" id="faq-content-1">
                        <p class="text-gray-600">
                            After payment confirmation, you'll receive a WhatsApp link to connect with our delivery agent. 
                            You'll negotiate the delivery fee and schedule directly with them. 
                            Delivery times vary based on your location and the agent's availability.
                        </p>
                    </div>
                </div>

                <!-- FAQ Item 2 -->
                <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                    <button class="flex justify-between items-center w-full p-6 text-left hover:bg-gray-50 transition-colors"
                            onclick="toggleFAQ(2)">
                        <span class="font-semibold text-gray-900">What payment methods do you accept?</span>
                        <i class="fas fa-chevron-down text-pink-primary transition-transform" id="faq-icon-2"></i>
                    </button>
                    <div class="px-6 pb-6 hidden" id="faq-content-2">
                        <p class="text-gray-600">
                            We accept payments via Paystack (credit/debit cards, bank transfers) and cash on delivery. 
                            All online payments are processed securely through Paystack with 256-bit SSL encryption.
                        </p>
                    </div>
                </div>

                <!-- FAQ Item 3 -->
                <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                    <button class="flex justify-between items-center w-full p-6 text-left hover:bg-gray-50 transition-colors"
                            onclick="toggleFAQ(3)">
                        <span class="font-semibold text-gray-900">How can I track my order?</span>
                        <i class="fas fa-chevron-down text-pink-primary transition-transform" id="faq-icon-3"></i>
                    </button>
                    <div class="px-6 pb-6 hidden" id="faq-content-3">
                        <p class="text-gray-600">
                            Use the "Track Order" page on our website. Enter your order code and email address 
                            to see the current status. You can also communicate directly with your delivery agent 
                            via WhatsApp for real-time updates.
                        </p>
                    </div>
                </div>

                <!-- FAQ Item 4 -->
                <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                    <button class="flex justify-between items-center w-full p-6 text-left hover:bg-gray-50 transition-colors"
                            onclick="toggleFAQ(4)">
                        <span class="font-semibold text-gray-900">What is your return policy?</span>
                        <i class="fas fa-chevron-down text-pink-primary transition-transform" id="faq-icon-4"></i>
                    </button>
                    <div class="px-6 pb-6 hidden" id="faq-content-4">
                        <p class="text-gray-600">
                            We accept returns within 7 days of delivery for defective or damaged items. 
                            Please contact us via WhatsApp or email to initiate a return. 
                            Note that return shipping fees may apply depending on the reason for return.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.form-input {
    @apply w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-primary focus:border-pink-primary transition-colors;
}

.form-label {
    @apply block text-sm font-medium text-gray-700 mb-2;
}
</style>
@endpush

@push('scripts')
<script>
function toggleFAQ(id) {
    const content = document.getElementById(`faq-content-${id}`);
    const icon = document.getElementById(`faq-icon-${id}`);
    
    if (content.classList.contains('hidden')) {
        content.classList.remove('hidden');
        icon.classList.add('rotate-180');
    } else {
        content.classList.add('hidden');
        icon.classList.remove('rotate-180');
    }
}
</script>
@endpush