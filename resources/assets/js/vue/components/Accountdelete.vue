<template>
<div>
    <section id="accountdelete">
        <div class="container">
            <div class="row">
                <div class="col-md-3"></div>
                <div class="col-md-6 accountdelete6">
                    <div class="deleteform">
                        <h4> <b> Account Deletion Request</b></h4>
                        


                        <div class="tab-pane fade show" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
                            <div class="otp_logins">
                                <div class="otp_before">
                                    <div class="form-group">
                                        <label for=""> {{ $t('Mobile Number')}} </label>
                                        <input id="login_page_generate_otp" name="mobile_number" type="text" class="form-control mobile_number_login_page deleteMobile" :placeholder="$t('Enter Mobile Number')"> 
                                        <button type="button" @click.prevent="generateOtp_login_page()" class="fa fa-lock btn btn-primary generate_otp_1 login_otp" aria-hidden="true">{{ $t('Generate OTP') }}</button>
                                    </div>
                                    <div class="form-group popupOtp_login_page_group">
                                        <label for="">{{ $t('OTP') }}</label>
                                        <input id="popupOtp_login_page" type="text" name="otp"  class="form-control deleteOTP"  :placeholder="$t('OTP')+'..'">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <ul>
                            <li> Please make sure you don't have any pending orders in this account or any other pending activities. </li>
                            <li>If you have any pending payments, we will directly contact you about cancellation or completion.</li>
                            <li>You can permanently remove your address information from your account manage profile. We no longer store it.</li>
                            <li>Immediately complete your account deletion process. To know more read account deletion terms declare in the privacy policy  <router-link  :to="{ name: 'pages', params: {slug: 'privacy_policy'} }"> Read </router-link></li>
                            <li>If you delete your account then remove your entire record, along with associated personal data will be deleted from our server.</li>
                        </ul>



                        <div class="row">
                            <div class="col-md-12 text-right">
                                <div @click.prevent="accountDeleteRequest()" class="btn btn-primary deleteaccountbtn">Delete My Account</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3"></div>

            </div>
        </div>
    </section>
</div>
</template>
    
    
    
    
    
    
    
    
    
    
<script>
import axios from 'axios'
import Vue from 'vue';


export default {
    data(){
        return{
            // show:false,
            // errors:'',
        }
    },

    methods:{
        scrollToTop(){
            window.scrollTo(0,0);
        },
        generateOtp_login_page(){
            let formData = new FormData();
			formData.append('mobile_number', $('#login_page_generate_otp').val());

			let token = localStorage.getItem("token");
			let axiosConfig = {
				headers: {
					'Content-Type': 'application/json;charset=UTF-8',
					"Access-Control-Allow-Origin": "*",
					'Authorization': 'Bearer '+token
				}
			}
			axios.post(this.$baseUrl+'/api/v1/generate-otp',formData, axiosConfig).then(response => {

				if(response.data.status == 1){
					swal({
						title: response.data.message,
						icon: "success",
						timer: 3000
					});
				}else{
					swal ( "Oops", response.data.message, "error");
				}
			});
		},
        accountDeleteRequest(){
            let formData = new FormData();
			formData.append('mobile_number', $('.deleteMobile').val());
			formData.append('otp', $('.deleteOTP').val());
			axios.post(this.$baseUrl+'/api/v1/account-delete-request', formData).then(response => {
				if(response.data.status == 1){
                    swal({
                        title: response.data.message,
                        icon: "success",
                        timer: 3000
                    });
                    this.$store.commit('SET_AUTHENTICATED', false);
                    this.$store.commit('LOADED_USER', []);
                    this.$store.commit('LOADED_CART', []);
                    this.$store.commit('LOADED_COMPARE', []);
                    this.$store.commit('LOADED_NOTIFICATIONS', []);
                    localStorage.removeItem("auth");
                    localStorage.removeItem("cart");
                    localStorage.removeItem("token");
                    localStorage.removeItem("userID");
                    localStorage.removeItem("userName");
                    this.$store.dispatch('loadedUser');
                    this.$store.dispatch('loadedCart');
                    this.$store.dispatch('loadedVoucher');
                    this.$store.dispatch('loadedUsableVoucher');
                    localStorage.setItem("token", false);
                    $('.deleteMobile').val('');
                    $('.deleteOTP').val('');
				}else{
					swal ("Oops", response.data.message, "error");
				}
			});
        },




    },
    mounted(){
        this.scrollToTop();
        document.title = "Site Name | Account Delete"; 
    }

}
</script>

    
    
    
    
    
    
    