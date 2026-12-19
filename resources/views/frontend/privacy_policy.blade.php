<x-frontend-layout>
    <x-slot name="title">Privacy & Policy - Nest Ventures Ltd</x-slot>
    
<!-- Page Title -->
<div class="page-title-area">
    <div class="d-table">
        <div class="d-table-cell">
            <div class="container">
                <div class="title-content">
                    <h2>Privacy & Policy</h2>
                    <ul>
                        <li>
                            <a href="{{ route('home') }}">Home</a>
                        </li>
                        <li>
                            <span>Privacy & Policy</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End Page Title -->


<div class="nest_page ptb-100">
    <div class="container">
        <h1>Privacy Policy</h1>
        <p><strong>Effective Date:</strong> 2024-01-24</p>
        
        <h2>1. Information We Collect</h2>
        <p>We may collect the following types of information:</p>
        <ul>
            <li><strong>Personal Information:</strong> This includes your name, contact details, financial information, investment preferences, and any other relevant professional information.</li>
            <li><strong>Non-Personal Information:</strong> This includes device information, usage statistics, and other technical data to enhance user experience.</li>
            <li><strong>Transaction Data:</strong> Details about your investments, returns, and transaction history.</li>
            <li><strong>Communication Data:</strong> Any correspondence between you and NEST Ventures Limited, including emails, messages, and support inquiries.</li>
        </ul>
        
        <h2>2. How We Use Your Information</h2>
        <p>Your information is used to:</p>
        <ul>
            <li>Provide personalized investment and financial planning services.</li>
            <li>Facilitate investment transactions and manage your portfolio.</li>
            <li>Communicate with you regarding updates, new opportunities, and customer support.</li>
            <li>Improve our services and enhance user experience.</li>
            <li>Send book recommendations, job circulars, and skill-enhancing resources as relevant.</li>
            <li>Comply with legal obligations and regulatory requirements.</li>
        </ul>
        
        <h2>3. Data Security</h2>
        <p>We prioritize the security of your information and implement industry-standard encryption and security measures to protect against unauthorized access, disclosure, or alteration of your personal data. Our security practices are regularly reviewed and updated to ensure ongoing protection.</p>
        
        <h2>4. Sharing of Information</h2>
        <p>Your personal information is treated as confidential. We do not sell, trade, or rent your data to third parties. However, we may share information in the following cases:</p>
        <ul>
            <li><strong>Service Providers:</strong> With trusted service providers who assist us in operating our platform and delivering services, under strict confidentiality agreements.</li>
            <li><strong>Legal Requirements:</strong> As required by law, to comply with legal processes, or to protect the rights, property, or safety of NEST Ventures Limited, our users, or others.</li>
            <li><strong>Business Transfers:</strong> In the event of a merger, acquisition, or sale of assets, your information may be transferred as part of the transaction, subject to the same privacy protections.</li>
        </ul>
        
        <h2>5. Third-Party Links</h2>
        <p>Our platform may contain links to third-party websites. Please note that we are not responsible for the privacy practices or content of these sites. We encourage you to review their privacy policies before providing any personal information.</p>
        
        <h2>6. User Control</h2>
        <p>You have the right to:</p>
        <ul>
            <li><strong>Access:</strong> Request a copy of the personal information we hold about you.</li>
            <li><strong>Correct:</strong> Update or correct your personal information if it is inaccurate.</li>
            <li><strong>Delete:</strong> Request the deletion of your personal information, subject to legal and contractual obligations.</li>
            <li><strong>Manage Preferences:</strong> Adjust your preferences and manage notifications within the app settings.</li>
        </ul>
        <p>For assistance, contact our support team.</p>
        
        <h2>7. Changes to the Privacy Policy</h2>
        <p>We reserve the right to update our Privacy Policy at any time. Any changes will be communicated through the app or our website. Continued use of the app implies acceptance of these changes. Please review this policy periodically for updates.</p>
        
        <h2>8. Data Retention</h2>
        <p>We retain your personal information for as long as necessary to fulfill the purposes outlined in this policy, comply with legal obligations, and resolve disputes. Once the information is no longer needed, it will be securely deleted or anonymized.</p>
        
        <h2>9. Cookies and Tracking Technologies</h2>
        <p>Our website and app may use cookies and similar tracking technologies to enhance user experience, analyze usage patterns, and improve services. You can manage your cookie preferences through your browser settings.</p>
        
        <h2>10. International Data Transfers</h2>
        <p>Your personal information may be transferred to and processed in countries other than your own. We ensure that such transfers comply with applicable data protection laws and that your information is adequately protected.</p>
        
        <h2>11. Children's Privacy</h2>
        <p>Our services are not directed to individuals under the age of 18. We do not knowingly collect personal information from children. If we become aware that we have inadvertently received personal information from a child, we will delete it from our records.</p>
        
        <h2>12. Contact Information</h2>
        <p>For any privacy-related concerns or questions, please contact us at:</p>
        <div class="contact-info">
            <p><strong>Email:</strong> support@nestventuresltd.com</p>
            <p><strong>Address:</strong> House 10, Main Road, Block C, Banasree, Rampura, Dhaka 1219</p>
        </div>
        
        <p>By using NEST Ventures Limited, you agree to the terms outlined in this Privacy Policy.</p>
    </div>
</div>
<!-- End Book -->

@push('internal_css')
<style>
    .nest_page{
        font-family: Arial, sans-serif;
        line-height: 1.6;
        margin: 20px;
        /* background-color: #f4f4f4; */
        background-color: #fff;
    }

    .nest_page h1 {
        color: #333;
    }
    .nest_page h2 {
        color: #555;
    }
    .nest_page p {
        color: #666;
    }
    .nest_page ul {
        list-style: none;
        padding: 0;
    }
    .nest_page ul li {
        background: #fff;
        margin-bottom: 10px;
        padding: 20px;
        border-radius: 5px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }
    .nest_page a {
        color: #007BFF;
        text-decoration: none;
    }
    .nest_page a:hover {
        text-decoration: underline;
    }
</style>
@endpush

</x-frontend-layout>
