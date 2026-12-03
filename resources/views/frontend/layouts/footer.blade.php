    <!-- Comprehensive Footer -->
    <footer class="w-full bg-brand-600 relative overflow-hidden text-white">
        <div
            class="absolute -top-[160px] -left-[160px] w-[380px] h-[380px] bg-[#e61e38] rounded-full pointer-events-none hidden md:block">
        </div>
        <div
            class="absolute -bottom-[160px] -right-[160px] w-[380px] h-[380px] bg-[#e61e38] rounded-full pointer-events-none hidden md:block">
        </div>

        <div class="max-w-7xl mx-auto px-4 md:px-8 pt-12 md:pt-16 pb-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-8 pb-6 border-b border-brand-300">
                <div class="lg:col-span-2 flex flex-col gap-4">
                    <div class="flex items-center gap-2">
                        <a href="/" class="flex items-center gap-3 group font-semibold">
                            <img src="{{ asset('logo.webp') }}" alt="HBD Language Academy" class="w-auto">
                        </a>
                    </div>
                    <p class="text-sm text-neutral-200 max-w-md leading-relaxed">
                        At HBD Language Academy we are committed to transforming your dreams of international
                        exploration into reality. Our team of seasoned Visa Consultants is dedicated to providing
                        unparalleled guidance and support throughout your visa application.
                    </p>
                    
                </div>
                
                <div class="flex flex-col gap-3">
                    <h4 class="font-display font-bold text-base uppercase tracking-tight text-white ">
                       Our Courses
                    </h4>
                    <ul class="flex flex-col gap-2  text-sm">
                         <li class="text-neutral-200 hover:text-white transition-colors">
                                <a href="{{route('ielts')}}"> Coaching Classes (IELTS)</a>
                            </li>
                            <li class="text-neutral-200 hover:text-white transition-colors">
                                <a href="{{route('ielts')}}"> Mock Tests (IELTS)</a>
                            </li>
                         <li class="text-neutral-200 hover:text-white transition-colors">
                                <a href="{{route('pte')}}"> Coaching Classes (PTE)</a>
                            </li>
                            <li class="text-neutral-200 hover:text-white transition-colors">
                                <a href="{{route('pte')}}"> Mock Tests (PTE)</a>
                            </li>
                        <li class="text-neutral-200 hover:text-white transition-colors">
                            <a href="{{route('spoken-english')}}">Speaking English</a>
                        </li>
                        <li class="text-neutral-200 hover:text-white transition-colors">
                            <a href="{{route('writing-grammar')}}">Writing & Grammar</a>
                        </li>
                    </ul>
                </div>
                <div class="flex flex-col gap-3">
                    <h4 class="font-display font-bold text-base uppercase tracking-tight text-white ">
                       Useful Links
                    </h4>
                   <ul class="flex flex-col gap-2  text-sm">

                            <li class="text-neutral-200 hover:text-white transition-colors">
                                <a href="{{route('about')}}">About Us</a>
                            </li>
                            <li class="text-neutral-200 hover:text-white transition-colors">
                                <a href="{{route('contact')}}">Exam Registration</a>
                            </li>
                            <li class="text-neutral-200 hover:text-white transition-colors">
                                <a href="#">Blogs</a>
                            </li>
                            <li class="text-neutral-200 hover:text-white transition-colors">
                                <a href="#">Our Events</a>
                            </li>
                            <li class="text-neutral-200 hover:text-white transition-colors">
                                <a href="#"> FAQ</a>
                            </li>
                             <li class="text-neutral-200 hover:text-white transition-colors">
                                <a href="{{route('contact')}}">Contact Us</a>
                            </li>
                        </ul>
                </div>
                <div class="flex flex-col gap-3">
                    <h4 class="font-display font-bold text-base uppercase tracking-tight text-white ">
                        Our Location
                    </h4>
                    <div class="flex flex-col gap-1.5 text-sm text-neutral-200">
                        <p><strong class="text-white">Address:</strong> Standard Center, 27/1, 7th Floor, New Eskaton
                            Road, Dhaka-1000</p>
                        <p><strong class="text-white">Phone:</strong> 01978-855506</p>
                        <p><strong class="text-white">Email:</strong> info@hbdlanguageacademy.com</p>
                    </div>
                    <div class="flex space-x-3">
                        <a href="https://www.facebook.com/hbdlanguageacademy"
                            class="w-8 h-8 bg-white rounded-lg flex items-center justify-center text-slate-400 hover:bg-white hover:text-brand-600 transition"><i
                                class="fa-brands fa-facebook-f text-sm"></i></a>
                        <a href="#"
                            class="w-8 h-8 bg-white rounded-lg flex items-center justify-center text-slate-400 hover:bg-white hover:text-brand-600 transition"><i
                                class="fa-brands fa-twitter text-sm"></i></a>
                        <a href="#"
                            class="w-8 h-8 bg-white rounded-lg flex items-center justify-center text-slate-400 hover:bg-white hover:text-brand-600 transition"><i
                                class="fa-brands fa-instagram text-sm"></i></a>
                        <a href="#"
                            class="w-8 h-8 bg-white rounded-lg flex items-center justify-center text-slate-400 hover:bg-white hover:text-brand-600 transition"><i
                                class="fa-brands fa-linkedin-in text-sm"></i></a>
                    </div>
                </div>
            </div>
            <div class="pt-6 flex flex-col md:flex-row items-center justify-between gap-4  text-xs text-neutral-200">
                <p class="text-sm">Copyright © 2026 HBD Services. All Rights Reserved.</p>
                <div class="flex items-center gap-4 uppercase">
                    <a class="hover:text-white transition-colors" href="#">Privacy Policy</a>
                    <a class="hover:text-white transition-colors" href="#">Terms &amp; Conditions</a>
                </div>
            </div>
        </div>
    </footer>
