<?php include('header.php') ?>
<main>
    <section>
        <section class="relative z-[20] bg-[url('./assets/img/photos/emi-calcuator-banner.webp')] py-[150px] bg-cover bg-bottom ">
            <div class="container mx-auto px-4">
                <div class="flex flex-wrap">
                    <div class="w-full md:w-[50%]">
                        <p class="text-[#000] font-bold text-[25px] lg:text-[35px] pt-10 leading-tight">Believing, banking and<br>
                            achieving different
                        </p>
                        <p class="text-[#000] tet-[15px] pt-5">
                            Our team of experts uses a methodology to assess your eligibility<br class="hidden lg:block"> & process the requirements accordingly.
                        </p>
                    </div>
                </div>
            </div>
        </section>
    </section>
    <section class="py-6 lg:py-8">
        <div class="container mx-auto px-4">
            <div>
                <h1 class="text-[25px] lg:text-[35px] font-bold leading-tight text-center">EMI Calculator</h1>
            </div>
            <div class="mt-10 border border border-slate-300 px-5 py-10 rounded-lg">
                <div class="flex flex-wrap gap-y-8 justify-around">
                    <div class="w-full lg:w-[40%] flex justify-center flex-col">
                        <div>
                            <p class="bg-[#20AA4A] text-[20px] text-center text-white font-[500] px-8 py-3 w-full mb-5">Calculate your EMI</p>
                        </div>
                        <div class="mb-5">
                            <div class="flex justify-between items-center mb-3">
                                <label class="font-[500]" for="loan amoun">Loan Amount</label>
                                <input id="loanAmount" class="bg-[#D4FFE1] text-[#20AA4A] text-center py-2" type="text" value="₹ 0.00" readonly>
                            </div>
                            <input type="range" class="range-slider" value="0" min="0" max="10000000" step="5000" id="loanAmountRange">
                        </div>
                        <div class="mb-5">
                            <div class="flex justify-between items-center mb-3">
                                <label class="font-[500]" for="loan amoun">Interest in p.a</label>
                                <input id="interestRate" class="bg-[#D4FFE1] text-[#20AA4A] text-center py-2" type="text" value="0.5 %" readonly>
                            </div>
                            <input id="interestRange" type="range" class="range-slider" value="0" min="0" max="20" step="0.1">
                        </div>
                        <div class="mb-5">
                            <div class="flex justify-between items-center mb-3">
                                <label class="font-[500]" for="loan amoun">Loan Tenure</label>
                                <input id="loanYear" class="bg-[#D4FFE1] text-[#20AA4A] text-center py-2" type="text" value="1 Yrs" readonly>
                            </div>
                            <input id="loanYearRange" type="range" class="range-slider" value="0" min="0" max="15" step="1">
                        </div>
                       
                    </div>
                    <div class="w-full lg:w-[50%]">
                        <div>
                            <h6 class="text-[23px] text-center font-[400]">*EMI Breakup</h6>
                            <div class="mb-10">
                                <canvas id="myChart" style="width:100%;max-width:600px" class="mx-auto"></canvas>
                            </div>
                            <div class="flex flex-wrap gap-y-5 items-center gap-x-5 justify-center">
                                <div class="text-center">
                                    <p class="font-[400]">Monthly EMI</p>
                                    <p id="monthlyEmi" class="text-[#20AA4A] text-[20px] font-semibold">₹ 0.00</p>
                                </div>
                                <div class="h-[50px] w-[1px] bg-[#b1b1b1]"></div>
                                <div class="text-center">
                                    <p class="font-[400]">Total Interest</p>
                                    <p id="interestAmount" class="text-[#20AA4A] text-[20px] font-semibold">₹ 0.00</p>
                                </div>
                                <div class="h-[50px] w-[1px] bg-[#b1b1b1]"></div>
                                <div class="text-center">
                                    <p class="font-[400]">Principal Amount</p>
                                    <p id="principalAmount" class="text-[#20AA4A] text-[20px] font-semibold">₹ 0.00</p>
                                </div>
                                <div class="h-[50px] w-[1px] bg-[#b1b1b1]"></div>
                                <div class="text-center">
                                    <p class="font-[400]">Total Amount</p>
                                    <p id="totalAmount" class="text-[#20AA4A] text-[20px] font-semibold">₹ 0.00</p>
                                </div>
                            </div>
                            <div class='mt-5'>
                                <p class="text-[#343434] text-center text-[12px]">*Figures displayed are for reference purpose. Calculation might vary as per actual.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="py-6 lg:py-8">
        <div class="container mx-auto px-4">
            <div class="mb-5">
                <h2 class="text-center text-[25px] lg:text-[40px] font-bold">Our Partners</h2>
            </div>
            <section id="partner" class="splide loan-slide" aria-label="Splide Basic HTML Example">
                <div class="splide__track">
                    <ul class="splide__list">
                        <li class="splide__slide flex justify-center flex-col">
                            <div class="lg:mx-3">
                                <img class="w-full h-full p-2 lg:p-5" src="./assets/img/partner/bandhan.webp" alt="" width="200" height="200">
                            </div>
                        </li>
                        <li class="splide__slide flex justify-center flex-col">
                            <div class="lg:mx-3">
                                <img class="w-full h-full p-2 lg:p-5" src="./assets/img/partner/bob.webp" alt="" width="200" height="200">
                            </div>
                        </li>
                        <li class="splide__slide flex justify-center flex-col">
                            <div class="lg:mx-3">
                                <img class="w-full h-full p-2 lg:p-5" src="./assets/img/partner/icici.webp" alt="" width="200" height="200">
                            </div>
                        </li>
                        <li class="splide__slide flex justify-center flex-col">
                            <div class="lg:mx-3">
                                <img class="w-full h-full p-2 lg:p-5" src="./assets/img/partner/idfc.webp" alt="" width="200" height="200">
                            </div>
                        </li>
                        <li class="splide__slide flex justify-center flex-col">
                            <div class="lg:mx-3">
                                <img class="w-full h-full p-2 lg:p-5" src="./assets/img/partner/kotak.webp" alt="" width="200" height="200">
                            </div>
                        </li>
                        <li class="splide__slide flex justify-center flex-col">
                            <div class="lg:mx-3">
                                <img class="w-full h-full p-2 lg:p-5" src="./assets/img/partner/sbi.webp" alt="" width="200" height="200">
                            </div>
                        </li>
                    </ul>
                </div>
            </section>
        </div>
    </section>
    <section class="bg-[#FAFAFA] py-6 lg:py-8">
        <div class="container mx-auto px-4">
            <div>
                <h2 class="text-[25px] lg:text-[35px] font-bold leading-tight text-center">Frequently Asked Questions</h2>
            </div>
            <div class="mt-8">
                <div class="flex flex-wrap items-start">
                    <div class="w-full lg:w-[50%] px-1.5">
                        <div class="bg-[#FFFFFF] rounded-lg mb-3">
                            <button id="header-1" onclick="toggleAccordion(1)"
                                class="w-full flex justify-between text-left items-center text-slate-100 transition-colors duration-300 bg-[#F5F5F5]">
                                <span class="text-[15px] md:text-[18px] text-[#000] text-left px-3 leading-tight font-[400]">Q1. How can I apply for a business loan with Zyzha?</span>
                                <span id="icon-1" class="text-slate-800 transition-transform duration-300 bg-[#20AA4A] py-6 px-6">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor"
                                        class="w-4 h-4">
                                        <path fill="white"
                                            d="M8.75 3.75a.75.75 0 0 0-1.5 0v3.5h-3.5a.75.75 0 0 0 0 1.5h3.5v3.5a.75.75 0 0 0 1.5 0v-3.5h3.5a.75.75 0 0 0 0-1.5h-3.5v-3.5Z" />
                                    </svg>
                                </span>
                            </button>
                            <div id="content-1" class="overflow-hidden transition-all duration-300 ease-in-out px-5 border-b border-slate-300"
                                style="max-height: 0px;"> <!-- Set the default max-height -->
                                <div class="py-5">
                                    <p>Applying for a business loan with Zyzha is not only simple but hassle-free as well. You only need to visit our website, fill out the application form, and upload the required documents. Our team will get back to you with an approval decision in no time.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="w-full lg:w-[50%] px-1.5">
                        <!-- Accordion Item 2 -->
                        <div class="bg-[#FFFFFF] rounded-lg mb-3">
                            <button id="header-2" onclick="toggleAccordion(2)"
                                class="w-full flex justify-between text-left items-center text-slate-100 transition-colors duration-300 bg-[#F5F5F5]">
                                <span class="text-[15px] md:text-[18px] text-[#000] text-left px-3 leading-tight font-[400]">Q2. Does Zyzha offer instant business loans?</span>
                                <span id="icon-2" class="text-slate-800 transition-transform duration-300 bg-[#20AA4A] py-6 px-6">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor"
                                        class="w-4 h-4">
                                        <path fill="white"
                                            d="M8.75 3.75a.75.75 0 0 0-1.5 0v3.5h-3.5a.75.75 0 0 0 0 1.5h3.5v3.5a.75.75 0 0 0 1.5 0v-3.5h3.5a.75.75 0 0 0 0-1.5h-3.5v-3.5Z" />
                                    </svg>
                                </span>
                            </button>
                            <div id="content-2" class="max-h-0 overflow-hidden transition-all duration-300 ease-in-out px-5 border-b border-slate-300">
                                <div class="py-5">
                                    <p>Yes, we do! We at Zyzha specialise in instant loans for business owners with a fast approval process. We understand the urgency of your business needs. So, we ensure that you receive the funds quickly to keep things moving.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="w-full lg:w-[50%] px-1.5">
                        <!-- Accordion Item 3 -->
                        <div class="bg-[#FFFFFF] rounded-lg mb-3">
                            <button id="header-3" onclick="toggleAccordion(3)"
                                class="w-full flex justify-between text-left items-center text-slate-100 transition-colors duration-300 bg-[#F5F5F5]">
                                <span class="text-[15px] md:text-[18px] text-[#000] text-left px-3 leading-tight font-[400]">Q3. Can I get an MSME loan for a new business?</span>
                                <span id="icon-3" class="text-slate-800 transition-transform duration-300 bg-[#20AA4A] py-6 px-6">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor"
                                        class="w-4 h-4">
                                        <path fill="white"
                                            d="M8.75 3.75a.75.75 0 0 0-1.5 0v3.5h-3.5a.75.75 0 0 0 0 1.5h3.5v3.5a.75.75 0 0 0 1.5 0v-3.5h3.5a.75.75 0 0 0 0-1.5h-3.5v-3.5Z" />
                                    </svg>
                                </span>
                            </button>
                            <div id="content-3" class="max-h-0 overflow-hidden transition-all duration-300 ease-in-out px-5 border-b border-slate-300">
                                <div class="py-5">
                                    <p>Absolutely! You can. Zyzha can provide you with an MSME loan for new business. We help entrepreneurs kickstart their journey with the financial support they need to grow and succeed.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="w-full lg:w-[50%] px-1.5">
                        <div class="bg-[#FFFFFF] rounded-lg mb-3">
                            <button id="header-4" onclick="toggleAccordion(4)"
                                class="w-full flex justify-between text-left items-center text-slate-100 transition-colors duration-300 bg-[#F5F5F5]">
                                <span class="text-[15px] md:text-[18px] text-[#000] text-left px-3 leading-tight font-[400]">Q4. What makes Zyzha’s loans for business owners unique?</span>
                                <span id="icon-4" class="text-slate-800 transition-transform duration-300 bg-[#20AA4A] py-6 px-6">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor"
                                        class="w-4 h-4">
                                        <path fill="white"
                                            d="M8.75 3.75a.75.75 0 0 0-1.5 0v3.5h-3.5a.75.75 0 0 0 0 1.5h3.5v3.5a.75.75 0 0 0 1.5 0v-3.5h3.5a.75.75 0 0 0 0-1.5h-3.5v-3.5Z" />
                                    </svg>
                                </span>
                            </button>
                            <div id="content-4" class="max-h-0 overflow-hidden transition-all duration-300 ease-in-out px-5 border-b border-slate-300">
                                <div class="py-5">
                                    <p>Zyzha offers flexible repayment options, competitive interest rates, and personalised loan solutions. That makes our MSME business loans the ideal choice for business owners looking to expand or manage their operations.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.js"></script>
<script>

</script>
<?php include('footer.php'); ?>