@extends('userDashboard.layouts.main')

@section('content')
    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">

                <!-- start page title -->
                <div class="row">
                    <div class="col-12">
                        <form method="POST" action="{{ route('user.details.update') }}" id="web-form"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="form-group">
                                <label for="exampleInputEmail1">User Name</label>
                                <input type="text" value="{{ $user->username }}" name="username" class="form-control"
                                    placeholder="Enter user name">
                                    @error('username')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                            </div>
                            <div class="form-group">
                                <label for="exampleInputEmail1">Email</label>
                                <input type="email" value="{{ $user->email }}" name="email" class="form-control"
                                    placeholder="Enter email">
                                    @error('email')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                            </div>
                            
                            <!--<div class="form-group">-->
                            <!--    <label for="exampleInputEmail1">Phone</label>-->
                            <!--    <input type="text" value="{{ $user->phone }}" name="phone" class="form-control"-->
                            <!--        placeholder="Enter phone">-->
                            <!--        @error('phone')-->
                            <!--            <span class="text-danger">{{$message}}</span>-->
                            <!--        @enderror-->
                            <!--</div>-->
                            
                            <div class="form-group">
                                <label for="exampleInputEmail1">Image</label>
                                <input type="file" value="" name="image" class="form-control"
                                    placeholder="Enter member ship">
                                <img width="100" src="{{ asset('public/user-images/' . $user->image) }}" alt="">
                            </div>
                            <div class="form-group">
                                <label for="exampleInputEmail1">Member Ship</label>
                                <select class="form-control" name="member_ship" id="">
                                    <option value="1">Option</option>
                                    <option {{$user->membership_status == 1 ? 'selected' : ''}} value="1">Subscribed</option>
                                    <option {{$user->membership_status == 0 ? 'selected' : ''}} value="0">Unsubscribed</option>
                                </select>
                                {{-- <input type="text" value="" name="question" class="form-control"
                                     placeholder="Enter member ship"> --}}
                            </div>
                            <div class="form-group">
                                <label for="exampleInputEmail1">Balance</label>
                                <input type="text" value="{{ $user->balance }}" readonly name="question"
                                    class="form-control" placeholder="Enter balance">
                            </div>
                            
                            <div class="form-group">
                                <label for="exampleInputEmail1">Bio</label>
                                <textarea class="form-control" name="bio">{{ $user->bio }}</textarea>
                            </div>
                            
                            <div class="form-group">
                                <label for="exampleInputEmail1">Country</label>
                                <select name="address" class="form-control">
                                    <option value="">Select Country</option>
                                    <option value="Afghanistan" {{ $user->address == 'Afghanistan' ? 'selected' : '' }}>Afghanistan</option>
                                    <option value="Albania" {{ $user->address == 'Albania' ? 'selected' : '' }}>Albania</option>
                                    <option value="Algeria" {{ $user->address == 'Algeria' ? 'selected' : '' }}>Algeria</option>
                                    <option value="Andorra" {{ $user->address == 'Andorra' ? 'selected' : '' }}>Andorra</option>
                                    <option value="Angola" {{ $user->address == 'Angola' ? 'selected' : '' }}>Angola</option>
                                    <option value="Antigua and Barbuda" {{ $user->address == 'Antigua and Barbuda' ? 'selected' : '' }}>Antigua and Barbuda</option>
                                    <option value="Argentina" {{ $user->address == 'Argentina' ? 'selected' : '' }}>Argentina</option>
                                    <option value="Armenia" {{ $user->address == 'Armenia' ? 'selected' : '' }}>Armenia</option>
                                    <option value="Australia" {{ $user->address == 'Australia' ? 'selected' : '' }}>Australia</option>
                                    <option value="Austria" {{ $user->address == 'Austria' ? 'selected' : '' }}>Austria</option>
                                    <option value="Azerbaijan" {{ $user->address == 'Azerbaijan' ? 'selected' : '' }}>Azerbaijan</option>
                                    <option value="Bahamas" {{ $user->address == 'Bahamas' ? 'selected' : '' }}>Bahamas</option>
                                    <option value="Bahrain" {{ $user->address == 'Bahrain' ? 'selected' : '' }}>Bahrain</option>
                                    <option value="Bangladesh" {{ $user->address == 'Bangladesh' ? 'selected' : '' }}>Bangladesh</option>
                                    <option value="Barbados" {{ $user->address == 'Barbados' ? 'selected' : '' }}>Barbados</option>
                                    <option value="Belarus" {{ $user->address == 'Belarus' ? 'selected' : '' }}>Belarus</option>
                                    <option value="Belgium" {{ $user->address == 'Belgium' ? 'selected' : '' }}>Belgium</option>
                                    <option value="Belize" {{ $user->address == 'Belize' ? 'selected' : '' }}>Belize</option>
                                    <option value="Benin" {{ $user->address == 'Benin' ? 'selected' : '' }}>Benin</option>
                                    <option value="Bhutan" {{ $user->address == 'Bhutan' ? 'selected' : '' }}>Bhutan</option>
                                    <option value="Bolivia" {{ $user->address == 'Bolivia' ? 'selected' : '' }}>Bolivia</option>
                                    <option value="Bosnia and Herzegovina" {{ $user->address == 'Bosnia and Herzegovina' ? 'selected' : '' }}>Bosnia and Herzegovina</option>
                                    <option value="Botswana" {{ $user->address == 'Botswana' ? 'selected' : '' }}>Botswana</option>
                                    <option value="Brazil" {{ $user->address == 'Brazil' ? 'selected' : '' }}>Brazil</option>
                                    <option value="Brunei" {{ $user->address == 'Brunei' ? 'selected' : '' }}>Brunei</option>
                                    <option value="Bulgaria" {{ $user->address == 'Bulgaria' ? 'selected' : '' }}>Bulgaria</option>
                                    <option value="Burkina Faso" {{ $user->address == 'Burkina Faso' ? 'selected' : '' }}>Burkina Faso</option>
                                    <option value="Burundi" {{ $user->address == 'Burundi' ? 'selected' : '' }}>Burundi</option>
                                    <option value="Cabo Verde" {{ $user->address == 'Cabo Verde' ? 'selected' : '' }}>Cabo Verde</option>
                                    <option value="Cambodia" {{ $user->address == 'Cambodia' ? 'selected' : '' }}>Cambodia</option>
                                    <option value="Cameroon" {{ $user->address == 'Cameroon' ? 'selected' : '' }}>Cameroon</option>
                                    <option value="Canada" {{ $user->address == 'Canada' ? 'selected' : '' }}>Canada</option>
                                    <option value="Central African Republic" {{ $user->address == 'Central African Republic' ? 'selected' : '' }}>Central African Republic</option>
                                    <option value="Chad" {{ $user->address == 'Chad' ? 'selected' : '' }}>Chad</option>
                                    <option value="Chile" {{ $user->address == 'Chile' ? 'selected' : '' }}>Chile</option>
                                    <option value="China" {{ $user->address == 'China' ? 'selected' : '' }}>China</option>
                                    <option value="Colombia" {{ $user->address == 'Colombia' ? 'selected' : '' }}>Colombia</option>
                                    <option value="Comoros" {{ $user->address == 'Comoros' ? 'selected' : '' }}>Comoros</option>
                                    <option value="Congo (Congo-Brazzaville)" {{ $user->address == 'Congo (Congo-Brazzaville)' ? 'selected' : '' }}>Congo (Congo-Brazzaville)</option>
                                    <option value="Congo (DRC)" {{ $user->address == 'Congo (DRC)' ? 'selected' : '' }}>Congo (DRC)</option>
                                    <option value="Costa Rica" {{ $user->address == 'Costa Rica' ? 'selected' : '' }}>Costa Rica</option>
                                    <option value="Croatia" {{ $user->address == 'Croatia' ? 'selected' : '' }}>Croatia</option>
                                    <option value="Cuba" {{ $user->address == 'Cuba' ? 'selected' : '' }}>Cuba</option>
                                    <option value="Cyprus" {{ $user->address == 'Cyprus' ? 'selected' : '' }}>Cyprus</option>
                                    <option value="Czechia (Czech Republic)" {{ $user->address == 'Czechia (Czech Republic)' ? 'selected' : '' }}>Czechia (Czech Republic)</option>
                                    <option value="Denmark" {{ $user->address == 'Denmark' ? 'selected' : '' }}>Denmark</option>
                                    <option value="Djibouti" {{ $user->address == 'Djibouti' ? 'selected' : '' }}>Djibouti</option>
                                    <option value="Dominica" {{ $user->address == 'Dominica' ? 'selected' : '' }}>Dominica</option>
                                    <option value="Dominican Republic" {{ $user->address == 'Dominican Republic' ? 'selected' : '' }}>Dominican Republic</option>
                                    <option value="Ecuador" {{ $user->address == 'Ecuador' ? 'selected' : '' }}>Ecuador</option>
                                    <option value="Egypt" {{ $user->address == 'Egypt' ? 'selected' : '' }}>Egypt</option>
                                    <option value="El Salvador" {{ $user->address == 'El Salvador' ? 'selected' : '' }}>El Salvador</option>
                                    <option value="Equatorial Guinea" {{ $user->address == 'Equatorial Guinea' ? 'selected' : '' }}>Equatorial Guinea</option>
                                    <option value="Eritrea" {{ $user->address == 'Eritrea' ? 'selected' : '' }}>Eritrea</option>
                                    <option value="Estonia" {{ $user->address == 'Estonia' ? 'selected' : '' }}>Estonia</option>
                                    <option value="Eswatini" {{ $user->address == 'Eswatini' ? 'selected' : '' }}>Eswatini</option>
                                    <option value="Ethiopia" {{ $user->address == 'Ethiopia' ? 'selected' : '' }}>Ethiopia</option>
                                    <option value="Fiji" {{ $user->address == 'Fiji' ? 'selected' : '' }}>Fiji</option>
                                    <option value="Finland" {{ $user->address == 'Finland' ? 'selected' : '' }}>Finland</option>
                                    <option value="France" {{ $user->address == 'France' ? 'selected' : '' }}>France</option>
                                    <option value="Gabon" {{ $user->address == 'Gabon' ? 'selected' : '' }}>Gabon</option>
                                    <option value="Gambia" {{ $user->address == 'Gambia' ? 'selected' : '' }}>Gambia</option>
                                    <option value="Georgia" {{ $user->address == 'Georgia' ? 'selected' : '' }}>Georgia</option>
                                    <option value="Germany" {{ $user->address == 'Germany' ? 'selected' : '' }}>Germany</option>
                                    <option value="Ghana" {{ $user->address == 'Ghana' ? 'selected' : '' }}>Ghana</option>
                                    <option value="Greece" {{ $user->address == 'Greece' ? 'selected' : '' }}>Greece</option>
                                    <option value="Grenada" {{ $user->address == 'Grenada' ? 'selected' : '' }}>Grenada</option>
                                    <option value="Guatemala" {{ $user->address == 'Guatemala' ? 'selected' : '' }}>Guatemala</option>
                                    <option value="Guinea" {{ $user->address == 'Guinea' ? 'selected' : '' }}>Guinea</option>
                                    <option value="Guinea-Bissau" {{ $user->address == 'Guinea-Bissau' ? 'selected' : '' }}>Guinea-Bissau</option>
                                    <option value="Guyana" {{ $user->address == 'Guyana' ? 'selected' : '' }}>Guyana</option>
                                    <option value="Haiti" {{ $user->address == 'Haiti' ? 'selected' : '' }}>Haiti</option>
                                    <option value="Honduras" {{ $user->address == 'Honduras' ? 'selected' : '' }}>Honduras</option>
                                    <option value="Hungary" {{ $user->address == 'Hungary' ? 'selected' : '' }}>Hungary</option>
                                    <option value="Iceland" {{ $user->address == 'Iceland' ? 'selected' : '' }}>Iceland</option>
                                    <option value="India" {{ $user->address == 'India' ? 'selected' : '' }}>India</option>
                                    <option value="Indonesia" {{ $user->address == 'Indonesia' ? 'selected' : '' }}>Indonesia</option>
                                    <option value="Iran" {{ $user->address == 'Iran' ? 'selected' : '' }}>Iran</option>
                                    <option value="Iraq" {{ $user->address == 'Iraq' ? 'selected' : '' }}>Iraq</option>
                                    <option value="Ireland" {{ $user->address == 'Ireland' ? 'selected' : '' }}>Ireland</option>
                                    <option value="Israel" {{ $user->address == 'Israel' ? 'selected' : '' }}>Israel</option>
                                    <option value="Italy" {{ $user->address == 'Italy' ? 'selected' : '' }}>Italy</option>
                                    <option value="Jamaica" {{ $user->address == 'Jamaica' ? 'selected' : '' }}>Jamaica</option>
                                    <option value="Japan" {{ $user->address == 'Japan' ? 'selected' : '' }}>Japan</option>
                                    <option value="Jordan" {{ $user->address == 'Jordan' ? 'selected' : '' }}>Jordan</option>
                                    <option value="Kazakhstan" {{ $user->address == 'Kazakhstan' ? 'selected' : '' }}>Kazakhstan</option>
                                    <option value="Kenya" {{ $user->address == 'Kenya' ? 'selected' : '' }}>Kenya</option>
                                    <option value="Kiribati" {{ $user->address == 'Kiribati' ? 'selected' : '' }}>Kiribati</option>
                                    <option value="Korea (North)" {{ $user->address == 'Korea (North)' ? 'selected' : '' }}>Korea (North)</option>
                                    <option value="Korea (South)" {{ $user->address == 'Korea (South)' ? 'selected' : '' }}>Korea (South)</option>
                                    <option value="Kuwait" {{ $user->address == 'Kuwait' ? 'selected' : '' }}>Kuwait</option>
                                    <option value="Kyrgyzstan" {{ $user->address == 'Kyrgyzstan' ? 'selected' : '' }}>Kyrgyzstan</option>
                                    <option value="Laos" {{ $user->address == 'Laos' ? 'selected' : '' }}>Laos</option>
                                    <option value="Latvia" {{ $user->address == 'Latvia' ? 'selected' : '' }}>Latvia</option>
                                    <option value="Lebanon" {{ $user->address == 'Lebanon' ? 'selected' : '' }}>Lebanon</option>
                                    <option value="Lesotho" {{ $user->address == 'Lesotho' ? 'selected' : '' }}>Lesotho</option>
                                    <option value="Liberia" {{ $user->address == 'Liberia' ? 'selected' : '' }}>Liberia</option>
                                    <option value="Libya" {{ $user->address == 'Libya' ? 'selected' : '' }}>Libya</option>
                                    <option value="Liechtenstein" {{ $user->address == 'Liechtenstein' ? 'selected' : '' }}>Liechtenstein</option>
                                    <option value="Lithuania" {{ $user->address == 'Lithuania' ? 'selected' : '' }}>Lithuania</option>
                                    <option value="Luxembourg" {{ $user->address == 'Luxembourg' ? 'selected' : '' }}>Luxembourg</option>
                                    <option value="Madagascar" {{ $user->address == 'Madagascar' ? 'selected' : '' }}>Madagascar</option>
                                    <option value="Malawi" {{ $user->address == 'Malawi' ? 'selected' : '' }}>Malawi</option>
                                    <option value="Malaysia" {{ $user->address == 'Malaysia' ? 'selected' : '' }}>Malaysia</option>
                                    <option value="Maldives" {{ $user->address == 'Maldives' ? 'selected' : '' }}>Maldives</option>
                                    <option value="Mali" {{ $user->address == 'Mali' ? 'selected' : '' }}>Mali</option>
                                    <option value="Malta" {{ $user->address == 'Malta' ? 'selected' : '' }}>Malta</option>
                                    <option value="Marshall Islands" {{ $user->address == 'Marshall Islands' ? 'selected' : '' }}>Marshall Islands</option>
                                    <option value="Mauritania" {{ $user->address == 'Mauritania' ? 'selected' : '' }}>Mauritania</option>
                                    <option value="Mauritius" {{ $user->address == 'Mauritius' ? 'selected' : '' }}>Mauritius</option>
                                    <option value="Mexico" {{ $user->address == 'Mexico' ? 'selected' : '' }}>Mexico</option>
                                    <option value="Micronesia" {{ $user->address == 'Micronesia' ? 'selected' : '' }}>Micronesia</option>
                                    <option value="Moldova" {{ $user->address == 'Moldova' ? 'selected' : '' }}>Moldova</option>
                                    <option value="Monaco" {{ $user->address == 'Monaco' ? 'selected' : '' }}>Monaco</option>
                                    <option value="Mongolia" {{ $user->address == 'Mongolia' ? 'selected' : '' }}>Mongolia</option>
                                    <option value="Montenegro" {{ $user->address == 'Montenegro' ? 'selected' : '' }}>Montenegro</option>
                                    <option value="Morocco" {{ $user->address == 'Morocco' ? 'selected' : '' }}>Morocco</option>
                                    <option value="Mozambique" {{ $user->address == 'Mozambique' ? 'selected' : '' }}>Mozambique</option>
                                    <option value="Myanmar" {{ $user->address == 'Myanmar' ? 'selected' : '' }}>Myanmar</option>
                                    <option value="Namibia" {{ $user->address == 'Namibia' ? 'selected' : '' }}>Namibia</option>
                                    <option value="Nauru" {{ $user->address == 'Nauru' ? 'selected' : '' }}>Nauru</option>
                                    <option value="Nepal" {{ $user->address == 'Nepal' ? 'selected' : '' }}>Nepal</option>
                                    <option value="Netherlands" {{ $user->address == 'Netherlands' ? 'selected' : '' }}>Netherlands</option>
                                    <option value="New Zealand" {{ $user->address == 'New Zealand' ? 'selected' : '' }}>New Zealand</option>
                                    <option value="Nicaragua" {{ $user->address == 'Nicaragua' ? 'selected' : '' }}>Nicaragua</option>
                                    <option value="Niger" {{ $user->address == 'Niger' ? 'selected' : '' }}>Niger</option>
                                    <option value="Nigeria" {{ $user->address == 'Nigeria' ? 'selected' : '' }}>Nigeria</option>
                                    <option value="North Macedonia" {{ $user->address == 'North Macedonia' ? 'selected' : '' }}>North Macedonia</option>
                                    <option value="Norway" {{ $user->address == 'Norway' ? 'selected' : '' }}>Norway</option>
                                    <option value="Oman" {{ $user->address == 'Oman' ? 'selected' : '' }}>Oman</option>
                                    <option value="Pakistan" {{ $user->address == 'Pakistan' ? 'selected' : '' }}>Pakistan</option>
                                    <option value="Palau" {{ $user->address == 'Palau' ? 'selected' : '' }}>Palau</option>
                                    <option value="Panama" {{ $user->address == 'Panama' ? 'selected' : '' }}>Panama</option>
                                    <option value="Papua New Guinea" {{ $user->address == 'Papua New Guinea' ? 'selected' : '' }}>Papua New Guinea</option>
                                    <option value="Paraguay" {{ $user->address == 'Paraguay' ? 'selected' : '' }}>Paraguay</option>
                                    <option value="Peru" {{ $user->address == 'Peru' ? 'selected' : '' }}>Peru</option>
                                    <option value="Philippines" {{ $user->address == 'Philippines' ? 'selected' : '' }}>Philippines</option>
                                    <option value="Poland" {{ $user->address == 'Poland' ? 'selected' : '' }}>Poland</option>
                                    <option value="Portugal" {{ $user->address == 'Portugal' ? 'selected' : '' }}>Portugal</option>
                                    <option value="Qatar" {{ $user->address == 'Qatar' ? 'selected' : '' }}>Qatar</option>
                                    <option value="Romania" {{ $user->address == 'Romania' ? 'selected' : '' }}>Romania</option>
                                    <option value="Russia" {{ $user->address == 'Russia' ? 'selected' : '' }}>Russia</option>
                                    <option value="Rwanda" {{ $user->address == 'Rwanda' ? 'selected' : '' }}>Rwanda</option>
                                    <option value="Saint Kitts and Nevis" {{ $user->address == 'Saint Kitts and Nevis' ? 'selected' : '' }}>Saint Kitts and Nevis</option>
                                    <option value="Saint Lucia" {{ $user->address == 'Saint Lucia' ? 'selected' : '' }}>Saint Lucia</option>
                                    <option value="Saint Vincent and the Grenadines" {{ $user->address == 'Saint Vincent and the Grenadines' ? 'selected' : '' }}>Saint Vincent and the Grenadines</option>
                                    <option value="Samoa" {{ $user->address == 'Samoa' ? 'selected' : '' }}>Samoa</option>
                                    <option value="San Marino" {{ $user->address == 'San Marino' ? 'selected' : '' }}>San Marino</option>
                                    <option value="Sao Tome and Principe" {{ $user->address == 'Sao Tome and Principe' ? 'selected' : '' }}>Sao Tome and Principe</option>
                                    <option value="Saudi Arabia" {{ $user->address == 'Saudi Arabia' ? 'selected' : '' }}>Saudi Arabia</option>
                                    <option value="Senegal" {{ $user->address == 'Senegal' ? 'selected' : '' }}>Senegal</option>
                                    <option value="Serbia" {{ $user->address == 'Serbia' ? 'selected' : '' }}>Serbia</option>
                                    <option value="Seychelles" {{ $user->address == 'Seychelles' ? 'selected' : '' }}>Seychelles</option>
                                    <option value="Sierra Leone" {{ $user->address == 'Sierra Leone' ? 'selected' : '' }}>Sierra Leone</option>
                                    <option value="Singapore" {{ $user->address == 'Singapore' ? 'selected' : '' }}>Singapore</option>
                                    <option value="Slovakia" {{ $user->address == 'Slovakia' ? 'selected' : '' }}>Slovakia</option>
                                    <option value="Slovenia" {{ $user->address == 'Slovenia' ? 'selected' : '' }}>Slovenia</option>
                                    <option value="Solomon Islands" {{ $user->address == 'Solomon Islands' ? 'selected' : '' }}>Solomon Islands</option>
                                    <option value="Somalia" {{ $user->address == 'Somalia' ? 'selected' : '' }}>Somalia</option>
                                    <option value="South Africa" {{ $user->address == 'South Africa' ? 'selected' : '' }}>South Africa</option>
                                    <option value="South Sudan" {{ $user->address == 'South Sudan' ? 'selected' : '' }}>South Sudan</option>
                                    <option value="Spain" {{ $user->address == 'Spain' ? 'selected' : '' }}>Spain</option>
                                    <option value="Sri Lanka" {{ $user->address == 'Sri Lanka' ? 'selected' : '' }}>Sri Lanka</option>
                                    <option value="Sudan" {{ $user->address == 'Sudan' ? 'selected' : '' }}>Sudan</option>
                                    <option value="Suriname" {{ $user->address == 'Suriname' ? 'selected' : '' }}>Suriname</option>
                                    <option value="Sweden" {{ $user->address == 'Sweden' ? 'selected' : '' }}>Sweden</option>
                                    <option value="Switzerland" {{ $user->address == 'Switzerland' ? 'selected' : '' }}>Switzerland</option>
                                    <option value="Syria" {{ $user->address == 'Syria' ? 'selected' : '' }}>Syria</option>
                                    <option value="Taiwan" {{ $user->address == 'Taiwan' ? 'selected' : '' }}>Taiwan</option>
                                    <option value="Tajikistan" {{ $user->address == 'Tajikistan' ? 'selected' : '' }}>Tajikistan</option>
                                    <option value="Tanzania" {{ $user->address == 'Tanzania' ? 'selected' : '' }}>Tanzania</option>
                                    <option value="Thailand" {{ $user->address == 'Thailand' ? 'selected' : '' }}>Thailand</option>
                                    <option value="Timor-Leste" {{ $user->address == 'Timor-Leste' ? 'selected' : '' }}>Timor-Leste</option>
                                    <option value="Togo" {{ $user->address == 'Togo' ? 'selected' : '' }}>Togo</option>
                                    <option value="Tonga" {{ $user->address == 'Tonga' ? 'selected' : '' }}>Tonga</option>
                                    <option value="Trinidad and Tobago" {{ $user->address == 'Trinidad and Tobago' ? 'selected' : '' }}>Trinidad and Tobago</option>
                                    <option value="Tunisia" {{ $user->address == 'Tunisia' ? 'selected' : '' }}>Tunisia</option>
                                    <option value="Turkey" {{ $user->address == 'Turkey' ? 'selected' : '' }}>Turkey</option>
                                    <option value="Turkmenistan" {{ $user->address == 'Turkmenistan' ? 'selected' : '' }}>Turkmenistan</option>
                                    <option value="Tuvalu" {{ $user->address == 'Tuvalu' ? 'selected' : '' }}>Tuvalu</option>
                                    <option value="Uganda" {{ $user->address == 'Uganda' ? 'selected' : '' }}>Uganda</option>
                                    <option value="Ukraine" {{ $user->address == 'Ukraine' ? 'selected' : '' }}>Ukraine</option>
                                    <option value="United Arab Emirates" {{ $user->address == 'United Arab Emirates' ? 'selected' : '' }}>United Arab Emirates</option>
                                    <option value="United Kingdom" {{ $user->address == 'United Kingdom' ? 'selected' : '' }}>United Kingdom</option>
                                    <option value="United States of America" {{ $user->address == 'United States of America' ? 'selected' : '' }}>United States of America</option>
                                    <option value="Uruguay" {{ $user->address == 'Uruguay' ? 'selected' : '' }}>Uruguay</option>
                                    <option value="Uzbekistan" {{ $user->address == 'Uzbekistan' ? 'selected' : '' }}>Uzbekistan</option>
                                    <option value="Vanuatu" {{ $user->address == 'Vanuatu' ? 'selected' : '' }}>Vanuatu</option>
                                    <option value="Venezuela" {{ $user->address == 'Venezuela' ? 'selected' : '' }}>Venezuela</option>
                                    <option value="Vietnam" {{ $user->address == 'Vietnam' ? 'selected' : '' }}>Vietnam</option>
                                    <option value="Yemen" {{ $user->address == 'Yemen' ? 'selected' : '' }}>Yemen</option>
                                    <option value="Zambia" {{ $user->address == 'Zambia' ? 'selected' : '' }}>Zambia</option>
                                    <option value="Zimbabwe" {{ $user->address == 'Zimbabwe' ? 'selected' : '' }}>Zimbabwe</option>
                                
                                </select>

                            </div>

                            <div class="form-group">
                                <label for="exampleInputEmail1">Password</label>
                                <input type="password" value="" name="password" class="form-control"
                                    placeholder="Enter Password">
                                    @error('password')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                            </div>

                            <div class="form-group">
                                <label for="exampleInputEmail1">Confirm Password</label>
                                <input type="password" value="" name="c_password" class="form-control"
                                    placeholder="Enter Confirm Password">
                                    @error('c_password')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                            </div>

                            <div class="continue-btn mt-4">
                                <a href="javascript:void(0)" class="btn btn-danger" id="sub-btn">Update</a>
                            </div>

                        </form>
                    </div>
                </div>
                <!-- end page title -->
            </div> <!-- container-fluid -->
        </div>
    </div>
@endsection
@push('js')
    <script>
        $(document).ready(function() {
            $('#sub-btn').click(function() {
                $('#web-form').submit();
            })
        })
    </script>
@endpush
