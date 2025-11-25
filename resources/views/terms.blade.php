@extends('layout.app')

@section('title', 'Terms & Conditions')

@section('section')
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-10">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h1 class="mb-4 text-center">Terms & Conditions</h1>
                        <p>Welcome to <strong>Print & Ink Online</strong>. By accessing or using our website at <a
                                href="https://printandink.online">printandink.online</a>, you agree to comply with the
                            following terms and conditions. Please read them carefully before making a purchase.</p>

                        <h3 class="mt-4">1. Use of Website</h3>
                        <ul>
                            <li>You agree to use our website for lawful purposes only.</li>
                            <li>You must not attempt to access, interfere with, or misuse any part of the website or its
                                services.</li>
                            <li>Unauthorized use may result in suspension or legal action.</li>
                        </ul>

                        <h3 class="mt-4">2. Products and Pricing</h3>
                        <ul>
                            <li>All products and prices are listed in USD.</li>
                            <li>Product descriptions and availability are provided in good faith but may contain errors.
                            </li>
                            <li>Prices and promotions may change at any time without prior notice.</li>
                        </ul>

                        <h3 class="mt-4">3. Orders and Payment</h3>
                        <ul>
                            <li>Orders are confirmed only after successful payment.</li>
                            <li>We accept credit/debit cards, PayPal, and other secure payment methods.</li>
                            <li>Print & Ink Online reserves the right to cancel orders if fraud or suspicious activity is
                                detected.</li>
                        </ul>

                        <h3 class="mt-4">4. Shipping and Delivery</h3>
                        <ul>
                            <li>We ship across the United States using standard and express delivery options.</li>
                            <li>Delivery times are estimated and may vary due to factors beyond our control.</li>
                            <li>Customers are responsible for providing accurate shipping information.</li>
                        </ul>

                        <h3 class="mt-4">5. Returns and Refunds</h3>
                        <ul>
                            <li>
                                Please review our <a href="{{ url('refund-policy') }}">Refund Policy</a> for details
                                regarding returns, refunds, and exchanges.
                            </li>
                        </ul>

                        <h3 class="mt-4">6. Intellectual Property</h3>
                        <ul>
                            <li> All content on the website, including text, images, logos, and designs, is the property of
                                Print & Ink Online or its licensors.
                            </li>
                            <li>You may not copy, reproduce, or use any content without prior written permission.
                            </li>
                        </ul>

                        <h3 class="mt-4">7. Limitation of Liability</h3>
                        <ul>
                            <li> Print & Ink Online is not liable for indirect, incidental, or consequential damages arising
                                from the use of our website or products.
                            </li>
                            <li> We do not guarantee uninterrupted or error-free access to the website.
                            </li>
                        </ul>

                        <h3 class="mt-4">8. Privacy</h3>
                        <ul>
                            <li>
                                Your personal information is handled according to our <a
                                    href="{{ url('privacy-policy') }}">Privacy Policy</a>, which is incorporated by
                                reference.
                            </li>
                        </ul>

                        <h3 class="mt-4">9. Governing Law</h3>
                        <ul>

                            <li>These terms are governed by the laws of the United States, specifically the State of
                                California.
                            </li>
                            <li>Any disputes arising from these terms will be resolved in the courts located in California.
                            </li>
                        </ul>
                        <h3 class="mt-4">10. Changes to Terms</h3>
                        <ul>

                            <li>We may update these terms at any time without prior notice.
                            </li>
                            <li>Continued use of our website after changes constitutes acceptance of the updated terms.
                            </li>
                        </ul>
                        <h3 class="mt-4">📩 Contact Us</h3>
                        <p>For questions about these Terms & Conditions, email us at <a
                                href="mailto:support@printandink.online">support@printandink.online</a>.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
