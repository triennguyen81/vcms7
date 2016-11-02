<form action="./do.php" method="post">
						<!--Link cổng thanh toán-->
							<input type="text" name="virtualPaymentClientURL"
                                   size="63" value="https://mtf.onepay.vn/vpcpay/vpcpay.op"
                                   maxlength="250"/>
                        <!--Merchant ID Được cấp bởi OnePAY-->
                            <input type="text" name="vpc_Merchant" value="TESTONEPAY" size="20"
                           maxlength="16"/>
                        <!--Merchant AccessCode Được cấp bởi OnePAY-->
                           <input type="text" name="vpc_AccessCode" value="6BEB2546"
                           size="20" maxlength="8"/>
                        <!--Merchant Transaction Referenc ID giao dịch, giá trị phải khác nhau trong mỗi lần thanh(tối đa 40 ký tự toán-->
                           <input type="text" name="vpc_MerchTxnRef"
                           value="" size="20" maxlength="40"/>
                       	<!--Transaction OrderInfo Tên hóa đơn - (tối đa 34 ký tự)-->
                           <input type="text" name="vpc_OrderInfo" value="JSECURETEST01"
                           size="20" maxlength="34"/>
                        <!--Purchase Amount - Số tiền cần thanh toán,Đã được nhân với 100. VD: 1000000=10000VND-->
                           <input type="text" name="vpc_Amount" value="1000000" size="20"
                           maxlength="10"/>
                       	<!--Receipt ReturnURL Url nhận kết quả trả về sau khi giao dịch hoàn thành.-->
                           <input type="text" name="vpc_ReturnURL" size="45"
                           value="http://localhost/domestic_php_v2/source_code/dr.php"
                           maxlength="250"/>
                        <!--VPC Version Phiên bản modul (cố định)-->
                           <input type="text" name="vpc_Version" value="2" size="20"
                           maxlength="8"/>
                        <!--Command Type Loại request (cố định)-->
                          	<input type="text" name="vpc_Command" value="pay" size="20"
                           maxlength="16"/>
                        <!--Payment Server Display Language Locale-->
                           <input type="text" name="vpc_Locale" value="en" size="20"
                           maxlength="5"/>
                       	<!--IP address-->
                           <input type="text" name="vpc_TicketNo" maxlength="15"
                         	value=""/>
                        <!--Shipping Address-->
                         	<input type="text" name="vpc_SHIP_Street01" value="39A Ngo Quyen" size="20"
                           maxlength="500"/>
                        <!--Shipping Province-->
                           <input type="text" name="vpc_SHIP_Provice" value="Hoan Kiem"
                           size="20" maxlength="50"/>
                       	<!--Shipping City-->
                           <input type="text" name="vpc_SHIP_City" value="Ha Noi" size="20"
                           maxlength="50"/>
                        <!--Shipping Country-->
                           <input type="text" name="vpc_SHIP_Country" value="Viet Nam"
                           size="20" maxlength="50"/>
                        <!--Customer Phone-->
                           <input type="text" name="vpc_Customer_Phone" value="840904280949" size="20"
                           maxlength="50"/>
                        <!--Customer Email-->  
                           <input type="text" name="vpc_Customer_Email" size="20"
                           value="support@onepay.vn" maxlength="50"/>
                         <!--Customer Name-->    
                           <input type="text" name="vpc_Customer_Id" value="thanhvt" size="20"
                           maxlength="50"/>
                        <!--Billing Address-->
                           <input type="text" name="AVS_Street01" maxlength="500" value="194 Tran Quang Khai"/>
                        <!--Thành phố Ngân hàng phát hành-->
                           <input type="text" name="AVS_City" maxlength="200" value="Hanoi"/>
                        <!--Quận huyện Ngân hàng phát hành-->
                           <input type="text" name="AVS_StateProv" maxlength="200" value="Hoan Kiem"/>
                        <!--Mã vùng-->
                          	<input type="text" name="AVS_PostCode" maxlength="5" value="10000"/>
                        <!--Quốc gia-->
                        <div class="clearfix"></div>
                          	<select name="AVS_Country">
								<OPTION VALUE="">--Select Country--</OPTION>
								<OPTION VALUE="AF">Afghanistan</OPTION>
								<OPTION VALUE="AL">Albania</OPTION>
								<OPTION VALUE="DZ">Algeria</OPTION>
								<OPTION VALUE="AS">American Samoa</OPTION>
								<OPTION VALUE="AD">Andorra</OPTION>
								<OPTION VALUE="AO">Angola</OPTION>
								<OPTION VALUE="AI">Anguilla</OPTION>
								<OPTION VALUE="AQ">Antarctica</OPTION>
								<OPTION VALUE="AG">Antigua and Barbuda</OPTION>
								<OPTION VALUE="AR">Argentina</OPTION>
								<OPTION VALUE="AM">Armenia</OPTION>
								<OPTION VALUE="AW">Aruba</OPTION>
								<OPTION VALUE="AU">Australia</OPTION>
								<OPTION VALUE="AT">Austria</OPTION>
								<OPTION VALUE="AZ">Azerbaijan</OPTION>
								<OPTION VALUE="BS">Bahamas</OPTION>
								<OPTION VALUE="BH">Bahrain</OPTION>
								<OPTION VALUE="BD">Bangladesh</OPTION>
								<OPTION VALUE="BB">Barbados</OPTION>
								<OPTION VALUE="BY">Belarus</OPTION>
								<OPTION VALUE="BE">Belgium</OPTION>
								<OPTION VALUE="BZ">Belize</OPTION>
								<OPTION VALUE="BJ">Benin</OPTION>
								<OPTION VALUE="BM">Bermuda</OPTION>
								<OPTION VALUE="BT">Bhutan</OPTION>
								<OPTION VALUE="BO">Bolivia</OPTION>
								<OPTION VALUE="BA">Bosnia and Herzegovina</OPTION>
								<OPTION VALUE="BW">Botswana</OPTION>
								<OPTION VALUE="BV">Bouvet Island</OPTION>
								<OPTION VALUE="BR">Brazil</OPTION>
								<OPTION VALUE="IO">British Indian Ocean Territory</OPTION>
								<OPTION VALUE="VG">British Virgin Islands</OPTION>
								<OPTION VALUE="BN">Brunei</OPTION>
								<OPTION VALUE="BG">Bulgaria</OPTION>
								<OPTION VALUE="BF">Burkina Faso</OPTION>
								<OPTION VALUE="BI">Burundi</OPTION>
								<OPTION VALUE="KH">Cambodia</OPTION>
								<OPTION VALUE="CM">Cameroon</OPTION>
								<OPTION VALUE="CA">Canada</OPTION>
								<OPTION VALUE="CV">Cape Verde</OPTION>
								<OPTION VALUE="KY">Cayman Islands</OPTION>
								<OPTION VALUE="CF">Central African Republic</OPTION>
								<OPTION VALUE="TD">Chad</OPTION>
								<OPTION VALUE="CL">Chile</OPTION>
								<OPTION VALUE="CN">China</OPTION>
								<OPTION VALUE="CX">Christmas Island</OPTION>
								<OPTION VALUE="CC">Cocos Islands</OPTION>
								<OPTION VALUE="CO">Colombia</OPTION>
								<OPTION VALUE="KM">Comoros</OPTION>
								<OPTION VALUE="CG">Congo</OPTION>
								<OPTION VALUE="CK">Cook Islands</OPTION>
								<OPTION VALUE="CR">Costa Rica</OPTION>
								<OPTION VALUE="HR">Croatia</OPTION>
								<OPTION VALUE="CU">Cuba</OPTION>
								<OPTION VALUE="CY">Cyprus</OPTION>
								<OPTION VALUE="CZ">Czech Republic</OPTION>
								<OPTION VALUE="CI">Côte d'Ivoire</OPTION>
								<OPTION VALUE="DK">Denmark</OPTION>
								<OPTION VALUE="DJ">Djibouti</OPTION>
								<OPTION VALUE="DM">Dominica</OPTION>
								<OPTION VALUE="DO">Dominican Republic</OPTION>
								<OPTION VALUE="EC">Ecuador</OPTION>
								<OPTION VALUE="EG">Egypt</OPTION>
								<OPTION VALUE="SV">El Salvador</OPTION>
								<OPTION VALUE="GQ">Equatorial Guinea</OPTION>
								<OPTION VALUE="ER">Eritrea</OPTION>
								<OPTION VALUE="EE">Estonia</OPTION>
								<OPTION VALUE="ET">Ethiopia</OPTION>
								<OPTION VALUE="FK">Falkland Islands</OPTION>
								<OPTION VALUE="FO">Faroe Islands</OPTION>
								<OPTION VALUE="FJ">Fiji</OPTION>
								<OPTION VALUE="FI">Finland</OPTION>
								<OPTION VALUE="FR">France</OPTION>
								<OPTION VALUE="GF">French Guiana</OPTION>
								<OPTION VALUE="PF">French Polynesia</OPTION>
								<OPTION VALUE="TF">French Southern Territories</OPTION>
								<OPTION VALUE="GA">Gabon</OPTION>
								<OPTION VALUE="GM">Gambia</OPTION>
								<OPTION VALUE="GE">Georgia</OPTION>
								<OPTION VALUE="DE">Germany</OPTION>
								<OPTION VALUE="GH">Ghana</OPTION>
								<OPTION VALUE="GI">Gibraltar</OPTION>
								<OPTION VALUE="GR">Greece</OPTION>
								<OPTION VALUE="GL">Greenland</OPTION>
								<OPTION VALUE="GD">Grenada</OPTION>
								<OPTION VALUE="GP">Guadeloupe</OPTION>
								<OPTION VALUE="GU">Guam</OPTION>
								<OPTION VALUE="GT">Guatemala</OPTION>
								<OPTION VALUE="GN">Guinea</OPTION>
								<OPTION VALUE="GW">Guinea-Bissau</OPTION>
								<OPTION VALUE="GY">Guyana</OPTION>
								<OPTION VALUE="HT">Haiti</OPTION>
								<OPTION VALUE="HM">Heard Island And McDonald Islands</OPTION>
								<OPTION VALUE="HN">Honduras</OPTION>
								<OPTION VALUE="HK">Hong Kong</OPTION>
								<OPTION VALUE="HU">Hungary</OPTION>
								<OPTION VALUE="IS">Iceland</OPTION>
								<OPTION VALUE="IN">India</OPTION>
								<OPTION VALUE="ID">Indonesia</OPTION>
								<OPTION VALUE="IR">Iran</OPTION>
								<OPTION VALUE="IQ">Iraq</OPTION>
								<OPTION VALUE="IE">Ireland</OPTION>
								<OPTION VALUE="IL">Israel</OPTION>
								<OPTION VALUE="IT">Italy</OPTION>
								<OPTION VALUE="JM">Jamaica</OPTION>
								<OPTION VALUE="JP">Japan</OPTION>
								<OPTION VALUE="JO">Jordan</OPTION>
								<OPTION VALUE="KZ">Kazakhstan</OPTION>
								<OPTION VALUE="KE">Kenya</OPTION>
								<OPTION VALUE="KI">Kiribati</OPTION>
								<OPTION VALUE="KW">Kuwait</OPTION>
								<OPTION VALUE="KG">Kyrgyzstan</OPTION>
								<OPTION VALUE="LA">Laos</OPTION>
								<OPTION VALUE="LV">Latvia</OPTION>
								<OPTION VALUE="LB">Lebanon</OPTION>
								<OPTION VALUE="LS">Lesotho</OPTION>
								<OPTION VALUE="LR">Liberia</OPTION>
								<OPTION VALUE="LY">Libya</OPTION>
								<OPTION VALUE="LI">Liechtenstein</OPTION>
								<OPTION VALUE="LT">Lithuania</OPTION>
								<OPTION VALUE="LU">Luxembourg</OPTION>
								<OPTION VALUE="MO">Macao</OPTION>
								<OPTION VALUE="MK">Macedonia</OPTION>
								<OPTION VALUE="MG">Madagascar</OPTION>
								<OPTION VALUE="MW">Malawi</OPTION>
								<OPTION VALUE="MY">Malaysia</OPTION>
								<OPTION VALUE="MV">Maldives</OPTION>
								<OPTION VALUE="ML">Mali</OPTION>
								<OPTION VALUE="MT">Malta</OPTION>
								<OPTION VALUE="MH">Marshall Islands</OPTION>
								<OPTION VALUE="MQ">Martinique</OPTION>
								<OPTION VALUE="MR">Mauritania</OPTION>
								<OPTION VALUE="MU">Mauritius</OPTION>
								<OPTION VALUE="YT">Mayotte</OPTION>
								<OPTION VALUE="MX">Mexico</OPTION>
								<OPTION VALUE="FM">Micronesia</OPTION>
								<OPTION VALUE="MD">Moldova</OPTION>
								<OPTION VALUE="MC">Monaco</OPTION>
								<OPTION VALUE="MN">Mongolia</OPTION>
								<OPTION VALUE="MS">Montserrat</OPTION>
								<OPTION VALUE="MA">Morocco</OPTION>
								<OPTION VALUE="MZ">Mozambique</OPTION>
								<OPTION VALUE="MM">Myanmar</OPTION>
								<OPTION VALUE="NA">Namibia</OPTION>
								<OPTION VALUE="NR">Nauru</OPTION>
								<OPTION VALUE="NP">Nepal</OPTION>
								<OPTION VALUE="NL">Netherlands</OPTION>
								<OPTION VALUE="AN">Netherlands Antilles</OPTION>
								<OPTION VALUE="NC">New Caledonia</OPTION>
								<OPTION VALUE="NZ">New Zealand</OPTION>
								<OPTION VALUE="NI">Nicaragua</OPTION>
								<OPTION VALUE="NE">Niger</OPTION>
								<OPTION VALUE="NG">Nigeria</OPTION>
								<OPTION VALUE="NU">Niue</OPTION>
								<OPTION VALUE="NF">Norfolk Island</OPTION>
								<OPTION VALUE="KP">North Korea</OPTION>
								<OPTION VALUE="MP">Northern Mariana Islands</OPTION>
								<OPTION VALUE="NO">Norway</OPTION>
								<OPTION VALUE="OM">Oman</OPTION>
								<OPTION VALUE="PK">Pakistan</OPTION>
								<OPTION VALUE="PW">Palau</OPTION>
								<OPTION VALUE="PS">Palestine</OPTION>
								<OPTION VALUE="PA">Panama</OPTION>
								<OPTION VALUE="PG">Papua New Guinea</OPTION>
								<OPTION VALUE="PY">Paraguay</OPTION>
								<OPTION VALUE="PE">Peru</OPTION>
								<OPTION VALUE="PH">Philippines</OPTION>
								<OPTION VALUE="PN">Pitcairn</OPTION>
								<OPTION VALUE="PL">Poland</OPTION>
								<OPTION VALUE="PT">Portugal</OPTION>
								<OPTION VALUE="PR">Puerto Rico</OPTION>
								<OPTION VALUE="QA">Qatar</OPTION>
								<OPTION VALUE="RE">Reunion</OPTION>
								<OPTION VALUE="RO">Romania</OPTION>
								<OPTION VALUE="RU">Russia</OPTION>
								<OPTION VALUE="RW">Rwanda</OPTION>
								<OPTION VALUE="SH">Saint Helena</OPTION>
								<OPTION VALUE="KN">Saint Kitts And Nevis</OPTION>
								<OPTION VALUE="LC">Saint Lucia</OPTION>
								<OPTION VALUE="PM">Saint Pierre And Miquelon</OPTION>
								<OPTION VALUE="VC">Saint Vincent And The Grenadines</OPTION>
								<OPTION VALUE="WS">Samoa</OPTION>
								<OPTION VALUE="SM">San Marino</OPTION>
								<OPTION VALUE="ST">Sao Tome And Principe</OPTION>
								<OPTION VALUE="SA">Saudi Arabia</OPTION>
								<OPTION VALUE="SN">Senegal</OPTION>
								<OPTION VALUE="CS">Serbia and Montenegro</OPTION>
								<OPTION VALUE="SC">Seychelles</OPTION>
								<OPTION VALUE="SL">Sierra Leone</OPTION>
								<OPTION VALUE="SG">Singapore</OPTION>
								<OPTION VALUE="SK">Slovakia</OPTION>
								<OPTION VALUE="SI">Slovenia</OPTION>
								<OPTION VALUE="SB">Solomon Islands</OPTION>
								<OPTION VALUE="SO">Somalia</OPTION>
								<OPTION VALUE="ZA">South Africa</OPTION>
								<OPTION VALUE="GS">South Georgia And The South Sandwich Islands</OPTION>
								<OPTION VALUE="KR">South Korea</OPTION>
								<OPTION VALUE="ES">Spain</OPTION>
								<OPTION VALUE="LK">Sri Lanka</OPTION>
								<OPTION VALUE="SD">Sudan</OPTION>
								<OPTION VALUE="SR">Suriname</OPTION>
								<OPTION VALUE="SJ">Svalbard And Jan Mayen</OPTION>
								<OPTION VALUE="SZ">Swaziland</OPTION>
								<OPTION VALUE="SE">Sweden</OPTION>
								<OPTION VALUE="CH">Switzerland</OPTION>
								<OPTION VALUE="SY">Syria</OPTION>
								<OPTION VALUE="TW">Taiwan</OPTION>
								<OPTION VALUE="TJ">Tajikistan</OPTION>
								<OPTION VALUE="TZ">Tanzania</OPTION>
								<OPTION VALUE="TH">Thailand</OPTION>
								<OPTION VALUE="CD">The Democratic Republic Of Congo</OPTION>
								<OPTION VALUE="TL">Timor-Leste</OPTION>
								<OPTION VALUE="TG">Togo</OPTION>
								<OPTION VALUE="TK">Tokelau</OPTION>
								<OPTION VALUE="TO">Tonga</OPTION>
								<OPTION VALUE="TT">Trinidad and Tobago</OPTION>
								<OPTION VALUE="TN">Tunisia</OPTION>
								<OPTION VALUE="TR">Turkey</OPTION>
								<OPTION VALUE="TM">Turkmenistan</OPTION>
								<OPTION VALUE="TC">Turks And Caicos Islands</OPTION>
								<OPTION VALUE="TV">Tuvalu</OPTION>
								<OPTION VALUE="VI">U.S. Virgin Islands</OPTION>
								<OPTION VALUE="UG">Uganda</OPTION>
								<OPTION VALUE="UA">Ukraine</OPTION>
								<OPTION VALUE="AE">United Arab Emirates</OPTION>
								<OPTION VALUE="GB">United Kingdom</OPTION>
								<OPTION VALUE="US">United States</OPTION>
								<OPTION VALUE="UM">United States Minor Outlying Islands</OPTION>
								<OPTION VALUE="UY">Uruguay</OPTION>
								<OPTION VALUE="UZ">Uzbekistan</OPTION>
								<OPTION VALUE="VU">Vanuatu</OPTION>
								<OPTION VALUE="VA">Vatican</OPTION>
								<OPTION VALUE="VE">Venezuela</OPTION>
								<OPTION VALUE="VN">Vietnam</OPTION>
								<OPTION VALUE="WF">Wallis And Futuna</OPTION>
								<OPTION VALUE="EH">Western Sahara</OPTION>
								<OPTION VALUE="YE">Yemen</OPTION>
								<OPTION VALUE="ZM">Zambia</OPTION>
								<OPTION VALUE="ZW">Zimbabwe</OPTION>
								<OPTION VALUE="AX">Åland Islands</OPTION>
							</select>
							<div class="clearfix"></div>
							<select name="display">
		                        <option value="" selected="selected">Auto detect</option>
		                        <option value="mobile">Mobile</option>
		                    </select>
		                    <div class="clearfix"></div>
		                    <button type="submit">Thanh toán</button>
						</form>