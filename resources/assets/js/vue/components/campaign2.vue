<template>
<div>



<h2>Campanign2</h2>



</div>
</template>

<script>
import axios from 'axios'
import swal from 'sweetalert';
import Leftsidebar from './default/Leftsidebar';
import pagination from 'laravel-vue-pagination';



export default {
	data(){
		return{
            loading:false,
			is_user: '',
            baseurl:'',
            flashDeals:[],
		}
	},
	components:{
		Leftsidebar,
        pagination
	},
	methods:{
        imageLoadError(event){
            event.target.src = "/images/notfound.png";
        },
    	scrollToTop() {
            window.scrollTo(0,0);
        },
        load_flash_deals(){
			axios.get(this.$baseUrl+'/api/v1/get-flash-deals?upazila_id='+localStorage.getItem('upazail_id')).then(response => {
				this.flashDeals = response.data;
                this.loading = true;
			});
		},
	},
	mounted(){
        this.scrollToTop();
        this.load_flash_deals();
        this.baseurl = this.$baseUrl;
        document.title = "Site Name | Campaign"; 
	}

}
</script>