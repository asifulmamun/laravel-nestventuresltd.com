<x-frontend-layout>
    <x-slot name="title">Terms & Conditions - Nest Ventures Ltd</x-slot>
    
<!-- Page Title -->
<div class="page-title-area">
    <div class="d-table">
        <div class="d-table-cell">
            <div class="container">
                <div class="title-content">
                    <h2>Terms & Conditions</h2>
                    <ul>
                        <li>
                            <a href="{{ route('home') }}">Home</a>
                        </li>
                        <li>
                            <span>Terms & Conditions</span>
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
        <h1>Terms and Conditions</h1>

    <h2>1. Halal Investment Policy</h2>
    <ul>
        <li>NEST Ventures Limited exclusively invests in halal businesses. We ensure all projects comply with Islamic principles.</li>
        <li>We expect our investors to contribute only halal funds. Investments made with non-halal sources, such as bank loans, are strictly prohibited.</li>
        <li>If we discover that an investment is sourced from non-halal funds, we will immediately return the money to the investor.</li>
    </ul>

    <h2>2. Payment and Patience</h2>
    <ul>
        <li>While we strive to process payments promptly, there may be occasional delays due to unavoidable circumstances.</li>
        <li>We ask our investors to exercise patience and understanding during such times. We are committed to resolving any issues as quickly as possible.</li>
    </ul>

    <h2>3. Profit and Loss</h2>
    <ul>
        <li>Investing in business ventures involves inherent risks, including the possibility of profit and loss.</li>
        <li>Investors should understand that returns can vary. Some projects may yield high profits, while others may result in losses or lower profits.</li>
        <li>We encourage investors to remain cooperative and supportive, understanding the fluctuating nature of business returns.</li>
    </ul>

    <h2>4. Role of NEST Ventures Limited</h2>
    <ul>
        <li>NEST Ventures Limited does not operate any businesses directly. Our role is to facilitate investments in halal projects, helping investors grow their wealth in a compliant manner.</li>
        <li>We provide detailed risk assessments and information in each project proposal to ensure investors are fully informed of potential risks.</li>
        <li>While we take measures to minimize investment risks, we are not liable for any financial losses or lower-than-expected profits.</li>
    </ul>

    <h2>5. Risk Disclosure and Investor Awareness</h2>
    <ul>
        <li>We believe in full transparency. Every project proposal includes comprehensive details about associated risks.</li>
        <li>Investors are encouraged to thoroughly review these details and make informed decisions based on their risk tolerance and investment goals.</li>
    </ul>

    <h2>6. Non-Liability Clause</h2>
    <ul>
        <li>NEST Ventures Limited does not guarantee specific returns on investments and is not responsible for any losses incurred.</li>
        <li>We do not charge extra fees if a project generates higher-than-expected profits. Our focus is on facilitating fair and ethical investment opportunities.</li>
    </ul>

    <h2>7. Ethical and Transparent Practices</h2>
    <ul>
        <li>Our platform is built on principles of trust, ethics, and transparency. We maintain the highest standards of integrity in all our operations.</li>
        <li>We expect our investors to adhere to the same principles, ensuring a mutually beneficial and respectful relationship.</li>
    </ul>

    <h2>8. Support and Communication</h2>
    <ul>
        <li>We prioritize clear and open communication with our investors. For any questions, concerns, or support needs, investors can reach out to our team at <a href="mailto:support@nestventuresltd.com">support@nestventuresltd.com</a> or call us at 01913511188.</li>
        <li>Regular updates and reports are provided to keep investors informed about their investments and project progress.</li>
    </ul>

    <h2>Conclusion</h2>
    <p>By investing with NEST Ventures Limited, you agree to these terms and conditions. Our commitment is to provide you with ethical, halal investment opportunities while ensuring transparency and minimizing risks. Thank you for choosing NEST Ventures Limited as your trusted investment partner.</p>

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
