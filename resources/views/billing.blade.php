@extends('layout.app')

@section('section')
    <div class="container-fluid top-banner-bg-style">
        <div class="container">
            <div class="row reverseMobile">
                <div class="col-md-6 col-12 ">
                    <h3 class="h1">Addresses</h3>
                </div>
                <div class="col-md-6 col-12 align-content-center pb-2">
                    <a href="{{ url('/') }}"><i class="fa-regular fa-house"></i> Home </a>
                   <a href="{{ url('/my-account/dashboard') }}"><i class="fa-solid fa-angle-right"></i> Dashboard</a>
                    <i class="fa-solid fa-angle-right"></i>
                    Addresses
                </div>
            </div>
        </div>

    </div>
    <div class="container p-5cu ">
        <div class="row">
            @include('layout.left-sb')

            <div class="col-md-8 col-12">

                @if ($errors->any())
                    @foreach ($errors->all() as $error)
                    @endforeach
                @endif

                @if (session('success'))
                    <div class="alert alert-success mt-4">{{ session('success') }}</div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger mt-4">{{ session('error') }}</div>
                @endif

                <div class="container-3">
                    @if ($user_details->billing)
                        <div class="div-address-sec">
                            <h4>Billing Address</h4>
                            <hr>
                            <p class="mb-2"><strong> Name: </strong>{{ $user_details->billing->first_name }}
                                {{ $user_details->billing->last_name }}</p>
                            <p class="mb-2"><strong> Country: </strong>{{ $user_details->billing->country }}</p>
                            <p class="mb-2"><strong> Company Name: </strong>{{ $user_details->billing->company_name }}</p>
                            <p class="mb-2"><strong> Country: </strong>{{ $user_details->billing->country }}</p>
                            <p class="mb-2"><strong> Address Main: </strong>{{ $user_details->billing->address_main }}</p>
                            <p class="mb-2"><strong> Address Opt: </strong>{{ $user_details->billing->address_opt }}</p>
                            <p class="mb-2"><strong> Town: </strong>{{ $user_details->billing->town }}</p>
                            <p class="mb-2"><strong> County: </strong>{{ $user_details->billing->county }}</p>
                            <p class="mb-2"><strong> Post Code: </strong>{{ $user_details->billing->postcode }}</p>

                            <form action="{{ route('delete.billing') }}" method="post">
                                @csrf
                                <button type="submit" class="btn btn-danger">Delete and Add Address</button>
                            </form>
                        </div>
                    @else
                        <form action="{{ route('billing.address') }}" method="post">
                            @csrf
                            <div class="row mt-0">
                                <div class="col-md-6 col-12">
                                    <label for="" class="form-label mt-2 pt-2">First name</label>
                                    <input type="text" class="form-control padding-9" name="first_name" id="">
                                    @error('first_name')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 col-12">
                                    <label for="" class="form-label mt-2 pt-2">Last name</label>
                                    <input type="text" class="form-control padding-9" name="last_name" id="">
                                    @error('last_name')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="row mt-0">
                                <div class="col-md-6 col-12">
                                    <label for="" class="form-label mt-2 pt-2">Company name (optional)</label>
                                    <input type="text" class="form-control padding-9" name="company_name" id="">
                                    @error('company_name')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 col-12">
                                    <label for="" class="form-label mt-2 pt-2">Country / Region <span
                                            class="red-star">*</span></label>
                                    <select name="country" class="form-control padding-9" id="country">
                                        <option value="">Select Country</option>
                                        <option value="Afghanistan">Afghanistan</option>
                                        <option value="Albania">Albania</option>
                                        <option value="Algeria">Algeria</option>
                                        <option value="Andorra">Andorra</option>
                                        <option value="Angola">Angola</option>
                                        <option value="Argentina">Argentina</option>
                                        <option value="Armenia">Armenia</option>
                                        <option value="Australia">Australia</option>
                                        <option value="Austria">Austria</option>
                                        <option value="Azerbaijan">Azerbaijan</option>
                                        <option value="Bahamas">Bahamas</option>
                                        <option value="Bahrain">Bahrain</option>
                                        <option value="Bangladesh">Bangladesh</option>
                                        <option value="Barbados">Barbados</option>
                                        <option value="Belarus">Belarus</option>
                                        <option value="Belgium">Belgium</option>
                                        <option value="Belize">Belize</option>
                                        <option value="Benin">Benin</option>
                                        <option value="Bhutan">Bhutan</option>
                                        <option value="Bolivia">Bolivia</option>
                                        <option value="Bosnia and Herzegovina">Bosnia and Herzegovina</option>
                                        <option value="Botswana">Botswana</option>
                                        <option value="Brazil">Brazil</option>
                                        <option value="Brunei">Brunei</option>
                                        <option value="Bulgaria">Bulgaria</option>
                                        <option value="Burkina Faso">Burkina Faso</option>
                                        <option value="Burundi">Burundi</option>
                                        <option value="Cambodia">Cambodia</option>
                                        <option value="Cameroon">Cameroon</option>
                                        <option value="Canada">Canada</option>
                                        <option value="Cape Verde">Cape Verde</option>
                                        <option value="Central African Republic">Central African Republic</option>
                                        <option value="Chad">Chad</option>
                                        <option value="Chile">Chile</option>
                                        <option value="China">China</option>
                                        <option value="Colombia">Colombia</option>
                                        <option value="Comoros">Comoros</option>
                                        <option value="Congo">Congo</option>
                                        <option value="Costa Rica">Costa Rica</option>
                                        <option value="Croatia">Croatia</option>
                                        <option value="Cuba">Cuba</option>
                                        <option value="Cyprus">Cyprus</option>
                                        <option value="Czech Republic">Czech Republic</option>
                                        <option value="Denmark">Denmark</option>
                                        <option value="Djibouti">Djibouti</option>
                                        <option value="Dominica">Dominica</option>
                                        <option value="Dominican Republic">Dominican Republic</option>
                                        <option value="Ecuador">Ecuador</option>
                                        <option value="Egypt">Egypt</option>
                                        <option value="El Salvador">El Salvador</option>
                                        <option value="Estonia">Estonia</option>
                                        <option value="Ethiopia">Ethiopia</option>
                                        <option value="Fiji">Fiji</option>
                                        <option value="Finland">Finland</option>
                                        <option value="France">France</option>
                                        <option value="Gabon">Gabon</option>
                                        <option value="Gambia">Gambia</option>
                                        <option value="Georgia">Georgia</option>
                                        <option value="Germany">Germany</option>
                                        <option value="Ghana">Ghana</option>
                                        <option value="Greece">Greece</option>
                                        <option value="Grenada">Grenada</option>
                                        <option value="Guatemala">Guatemala</option>
                                        <option value="Guinea">Guinea</option>
                                        <option value="Guyana">Guyana</option>
                                        <option value="Haiti">Haiti</option>
                                        <option value="Honduras">Honduras</option>
                                        <option value="Hungary">Hungary</option>
                                        <option value="Iceland">Iceland</option>
                                        <option value="India">India</option>
                                        <option value="Indonesia">Indonesia</option>
                                        <option value="Iran">Iran</option>
                                        <option value="Iraq">Iraq</option>
                                        <option value="Ireland">Ireland</option>
                                        <option value="Israel">Israel</option>
                                        <option value="Italy">Italy</option>
                                        <option value="Jamaica">Jamaica</option>
                                        <option value="Japan">Japan</option>
                                        <option value="Jordan">Jordan</option>
                                        <option value="Kazakhstan">Kazakhstan</option>
                                        <option value="Kenya">Kenya</option>
                                        <option value="Kuwait">Kuwait</option>
                                        <option value="Kyrgyzstan">Kyrgyzstan</option>
                                        <option value="Laos">Laos</option>
                                        <option value="Latvia">Latvia</option>
                                        <option value="Lebanon">Lebanon</option>
                                        <option value="Lesotho">Lesotho</option>
                                        <option value="Liberia">Liberia</option>
                                        <option value="Libya">Libya</option>
                                        <option value="Lithuania">Lithuania</option>
                                        <option value="Luxembourg">Luxembourg</option>
                                        <option value="Madagascar">Madagascar</option>
                                        <option value="Malawi">Malawi</option>
                                        <option value="Malaysia">Malaysia</option>
                                        <option value="Maldives">Maldives</option>
                                        <option value="Mali">Mali</option>
                                        <option value="Malta">Malta</option>
                                        <option value="Mauritania">Mauritania</option>
                                        <option value="Mauritius">Mauritius</option>
                                        <option value="Mexico">Mexico</option>
                                        <option value="Moldova">Moldova</option>
                                        <option value="Monaco">Monaco</option>
                                        <option value="Mongolia">Mongolia</option>
                                        <option value="Montenegro">Montenegro</option>
                                        <option value="Morocco">Morocco</option>
                                        <option value="Mozambique">Mozambique</option>
                                        <option value="Myanmar">Myanmar</option>
                                        <option value="Namibia">Namibia</option>
                                        <option value="Nepal">Nepal</option>
                                        <option value="Netherlands">Netherlands</option>
                                        <option value="New Zealand">New Zealand</option>
                                        <option value="Nicaragua">Nicaragua</option>
                                        <option value="Niger">Niger</option>
                                        <option value="Nigeria">Nigeria</option>
                                        <option value="North Korea">North Korea</option>
                                        <option value="Norway">Norway</option>
                                        <option value="Oman">Oman</option>
                                        <option value="Pakistan">Pakistan</option>
                                        <option value="Palestine">Palestine</option>
                                        <option value="Panama">Panama</option>
                                        <option value="Paraguay">Paraguay</option>
                                        <option value="Peru">Peru</option>
                                        <option value="Philippines">Philippines</option>
                                        <option value="Poland">Poland</option>
                                        <option value="Portugal">Portugal</option>
                                        <option value="Qatar">Qatar</option>
                                        <option value="Romania">Romania</option>
                                        <option value="Russia">Russia</option>
                                        <option value="Rwanda">Rwanda</option>
                                        <option value="Saudi Arabia">Saudi Arabia</option>
                                        <option value="Senegal">Senegal</option>
                                        <option value="Serbia">Serbia</option>
                                        <option value="Seychelles">Seychelles</option>
                                        <option value="Singapore">Singapore</option>
                                        <option value="Slovakia">Slovakia</option>
                                        <option value="Slovenia">Slovenia</option>
                                        <option value="Somalia">Somalia</option>
                                        <option value="South Africa">South Africa</option>
                                        <option value="South Korea">South Korea</option>
                                        <option value="Spain">Spain</option>
                                        <option value="Sri Lanka">Sri Lanka</option>
                                        <option value="Sudan">Sudan</option>
                                        <option value="Suriname">Suriname</option>
                                        <option value="Swaziland">Swaziland</option>
                                        <option value="Sweden">Sweden</option>
                                        <option value="Switzerland">Switzerland</option>
                                        <option value="Syria">Syria</option>
                                        <option value="Taiwan">Taiwan</option>
                                        <option value="Tajikistan">Tajikistan</option>
                                        <option value="Tanzania">Tanzania</option>
                                        <option value="Thailand">Thailand</option>
                                        <option value="Togo">Togo</option>
                                        <option value="Trinidad and Tobago">Trinidad and Tobago</option>
                                        <option value="Tunisia">Tunisia</option>
                                        <option value="Turkey">Turkey</option>
                                        <option value="Turkmenistan">Turkmenistan</option>
                                        <option value="Uganda">Uganda</option>
                                        <option value="Ukraine">Ukraine</option>
                                        <option value="United Arab Emirates">United Arab Emirates</option>
                                        <option value="United Kingdom">United Kingdom</option>
                                        <option value="United States">United States</option>
                                        <option value="Uruguay">Uruguay</option>
                                        <option value="Uzbekistan">Uzbekistan</option>
                                        <option value="Venezuela">Venezuela</option>
                                        <option value="Vietnam">Vietnam</option>
                                        <option value="Yemen">Yemen</option>
                                        <option value="Zambia">Zambia</option>
                                        <option value="Zimbabwe">Zimbabwe</option>
                                    </select>
                                    @error('country')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="row mt-0">
                                <div class="col-12">
                                    <label for="" class="form-label mt-2 pt-2">Street address <span
                                            class="red-star">*</span></label>
                                    <input type="text" class="form-control mb-1 padding-9 mb-3" name="address_main"
                                        id="" placeholder="House number and street name">
                                    @error('address_main')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                    <input type="text" class="form-control mb-1 padding-9" name="address_opt"
                                        id="" placeholder="Apartment, suite, unit, etc.(optional)">
                                    @error('address_opt')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="row mt-0">
                                <div class="col-md-6 col-12">
                                    <label for="" class="form-label mt-2 pt-2">Town / City <span
                                            class="red-star">*</span></label>
                                    <input type="text" class="form-control padding-9" name="town" id="">
                                    @error('town')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 col-12">
                                    <label for="" class="form-label mt-2 pt-2">County (optional)</label>
                                    <input type="text" class="form-control padding-9" name="county" id="">
                                    @error('county')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 col-12">
                                    <label for="" class="form-label mt-2 pt-2">Postal Code <span
                                            class="red-star">*</span></label>
                                    <input type="number" class="form-control padding-9" name="postcode" id="">
                                    @error('postcode')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 col-12">
                                    <label for="" class="form-label mt-2 pt-2">Phone <span
                                            class="red-star">*</span></label>
                                    <input type="number" class="form-control padding-9" name="phone" id="">
                                    @error('phone')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 col-12">
                                    <label for="" class="form-label mt-2 pt-2">Email address <span
                                            class="red-star">*</span></label>
                                    <input type="email" class="form-control padding-9" name="email" id="">
                                    @error('email')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mt-3">
                                <button class="btn-custom-red btn pt-1 pb-2 px-3 text-light" type="submit">Save Changes
                                </button>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>

    </div>
@endsection
