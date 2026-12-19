<x-frontend-layout>
    <x-slot name="title">Return and Refund Policy - Nest Ventures Ltd</x-slot>
    
<!-- Page Title -->
<div class="page-title-area">
    <div class="d-table">
        <div class="d-table-cell">
            <div class="container">
                <div class="title-content">
                    <h2>Return and Refund Policy</h2>
                    <ul>
                        <li>
                            <a href="{{ route('home') }}">Home</a>
                        </li>
                        <li>
                            <span>Return and Refund Policy</span>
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
        <h1>Return and Refund Policy</h1>
        <p>At NEST, we prioritize transparency and flexibility in our investment processes. Our return and refund policy is designed to ensure clarity and confidence for all our investors. Below are the key aspects of our policy:</p>
    
        <h2>Standard Return Process</h2>
        <ul>
            <li>
                <h3>Project Completion:</h3>
                <ul>
                    <li>For each project, a deed is created specifying the investment terms and duration.</li>
                    <li>Upon the completion of the project term, the invested amount will be returned to investors.</li>
                    <li>This process typically takes up to one month post-completion to liquidate and distribute the funds.</li>
                </ul>
            </li>
        </ul>
    
        <h2>Urgent Withdrawal Requests</h2>
        <ul>
            <li>
                <h3>Urgent Withdrawals:</h3>
                <ul>
                    <li>In cases where there is an urgent need to withdraw funds before the project completion, investors can request an urgent withdrawal.</li>
                    <li>Standard urgent withdrawals are processed within two to six months, as per the terms outlined in the project deed.</li>
                </ul>
            </li>
            <li>
                <h3>Accelerated Urgent Withdrawals:</h3>
                <ul>
                    <li>For more pressing needs, we offer an option to expedite the process by seeking a replacement investor.</li>
                    <li>If an alternative investor is found who can match the initial investment, we can process the refund as quickly as possible.</li>
                    <li>The timeline for this expedited process depends on finding a suitable replacement investor, but we aim to facilitate this swiftly to meet urgent needs.</li>
                </ul>
            </li>
        </ul>
    
        <h2>Additional Considerations</h2>
        <ul>
            <li>
                <h3>Communication:</h3>
                <ul>
                    <li>Investors will be kept informed throughout the withdrawal process, with regular updates on the status of their request.</li>
                    <li>Clear communication channels are maintained to address any concerns and provide timely information.</li>
                </ul>
            </li>
            <li>
                <h3>Flexibility:</h3>
                <ul>
                    <li>Our policy is designed to offer flexibility while ensuring the stability and success of the projects we manage.</li>
                    <li>We strive to accommodate the diverse needs of our investors, balancing urgency with the practicalities of investment liquidity.</li>
                </ul>
            </li>
            <li>
                <h3>Support:</h3>
                <ul>
                    <li>Our dedicated support team is available to assist investors with their withdrawal requests and any other inquiries.</li>
                    <li>Investors can reach out to us at any time for guidance and support throughout the investment and withdrawal process.</li>
                </ul>
            </li>
            <li>
                <h3>Documentation:</h3>
                <ul>
                    <li>All terms related to returns and refunds are clearly outlined in the project deeds, ensuring full transparency.</li>
                    <li>Investors are encouraged to review these terms and seek clarification to understand their investment fully.</li>
                </ul>
            </li>
        </ul>
    
        <h2>Contact Us</h2>
        <p>For any urgent withdrawal requests or more information regarding our return and refund policy, please contact our support team at <a href="mailto:support@nestventuresltd.com">support@nestventuresltd.com</a> or call us at 01913511188.</p>
    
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
