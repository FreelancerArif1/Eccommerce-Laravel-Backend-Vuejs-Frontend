<template>
    <div :class="'page_'+$route.name" id="app">
		<compHeader :homeCategories="fname" :site_info="site_info" :categories="categories" :categoryLoading="categoryLoading" :navbars="navbars" :site_infosocial_login="site_infosocial_login"></compHeader>
		<router-view :site_info="site_info" :loading1="loading1" :all_slider="all_slider"/>
		<compFooter :site_info="site_info"></compFooter>
	</div>
</template>



<script>
import compHeader from './default/Header';
import compFooter from './default/Footer';
import Vue from 'vue';
import axios from 'axios'


export default {
	data(){
		return{
			fname:'',
			loadedData:[],
			navbars:'',
			site_info:'',
			site_infosocial_login:0,
			categories:[],
			categoryLoading:false,
			loading1: false,
			all_slider:[],
		}
	},
	components:{
		compHeader,
		compFooter
	},
	
	methods:{
		scrollToTop(){
			window.scrollTo(0,0);
		},
		load_Slider(){
			axios.get(this.$baseUrl+'/api/v1/sliders').then(response => {
				this.all_slider = response.data;
				$('.nav_wrapper').show();
				this.loading1 = true;
			});
		},
		load_categories(){
			let axiosConfig = {
			headers: {
				'X-localization': localStorage.getItem('lang')
			}
			}
			axios.get(this.$baseUrl+'/api/v1/categories', axiosConfig).then(response => {
			this.categories = response.data;
			this.categoryLoading=true;
			});
		},
		site_information(){
         let axiosConfig = {
           headers: {
             'X-localization': localStorage.getItem('lang')
           }
         }
         axios.get(this.$baseUrl+'/api/v1/site-info?upazail_id='+localStorage.getItem('upazail_id'), axiosConfig).then(response => {
            this.site_info = response.data;
            this.navbars = response.data.navbars
            if(this.site_infosocial_login == 1){
               this.initFacebook();
               this.logInWithGoogle();
            }
            
         });
       },
	},
	
	mounted(){
		this.scrollToTop();
		this.site_information();
		this.load_Slider();
		this.load_categories();
		this.$store.dispatch('loadedUser');
		this.$store.dispatch('loadedCart');
		//this.$store.dispatch('loadedCompares');


		jQuery(document).ready(function(){
			$("#sticky_category").slideUp();
		});


jQuery(document).on('mouseleave', '.mouse_leave_div', function() {
    jQuery("#sticky_category").slideUp();
    jQuery("#layer2_main").slideUp();
    jQuery("#layer3_main").slideUp();
	$('.desktop_sticky_menu_parent').removeClass('hidenav');
});
jQuery(document).on('mouseover', '#searchbar_section', function() {
    jQuery("#sticky_category").slideUp();
    jQuery("#layer2_main").slideUp();
    jQuery("#layer3_main").slideUp();
	$('.desktop_sticky_menu_parent').removeClass('hidenav');
});


jQuery(document).on('mouseleave','#sticky_category',function(){
    jQuery("#sticky_category").slideUp();
    jQuery("#layer2_main").slideUp();
    jQuery("#layer3_main").slideUp();
	$('.desktop_sticky_menu_parent').removeClass('hidenav');
 });
 
 jQuery(document).on('click', '.desktop_sticky_menu_parent',function(event){
    event.preventDefault();
	if($(this).hasClass('hidenav')){
		$(this).removeClass('hidenav');
		$("#sticky_category").slideUp();
	}else{
		$(this).addClass('hidenav');
		$("#sticky_category").slideDown();
	}
 });
		
		
	},
}

</script>





