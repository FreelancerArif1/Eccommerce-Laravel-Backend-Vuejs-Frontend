<template>
    <div class="row">
        <div class="col-8 col-sm-8 col-md-7">
            <img :src="this.$baseUrl+'/'+banner"  alt="campaing">
            <div :class="'comoncount comonstartorend '+'dynamicdatetile dynamicdatetile'+index"></div>
        </div>
        <div class="col-4 col-sm-4 col-md-5 pl-0">
            <div id="dynamic_countdown_wrapper">
                <div class="row">
                    <div class="col-md-6">
                        <div :class="'comoncount comoncount2 comondays '+'days'+index"></div>
                    </div>
                    <div class="col-md-6">
                        <div :class="'comoncount comoncount2 comonhours '+'hours'+index"></div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div :class="'comoncount comoncount2 comonminutes '+'minutes'+index"></div>
                    </div>
                    <div class="col-md-6">
                        <div :class="'comoncount comoncount2 comonseconds '+'seconds'+index"></div>
                    </div>
                </div>
                
                
                
            </div>
        </div>
    </div>
</template>


<script>
export default {
    props: ["days", "hours", "minutes", "seconds", 'end_date', 'index', 'datetile', 'start_in', 'end_in', 'start_date', 'banner'],
    data(){
		return{
            //end_date:end_date,
        }
    },
    methods:{
        loadMethod(){
            let that = this;
            
            function makeTimer(){
                // var endTime = new Date("29 April 2025 9:56:00 GMT+01:00");
                // endTime = (Date.parse(endTime) / 1000);
                if(that.end_date){
                    var index = that.index;
                    
                    var start_in_date = (Date.parse(that.start_in) / 1000);
                    var end_in_date = (Date.parse(that.end_in) / 1000);
                    var now = new Date();
                    now = (Date.parse(now) / 1000);
                    var attr = $(".expired"+index).find('a').attr('href');
         


                    if(now <= start_in_date){
                        $(".dynamicdatetile"+index).text('Campaign Starts In');
                        var endTime = (Date.parse(that.start_date) / 1000);
                        var timeLeft = endTime - now;
                        var days = Math.floor(timeLeft / 86400); 
                        var hours = Math.floor((timeLeft - (days * 86400)) / 3600);
                        var minutes = Math.floor((timeLeft - (days * 86400) - (hours * 3600 )) / 60);
                        var seconds = Math.floor((timeLeft - (days * 86400) - (hours * 3600) - (minutes * 60)));
                        if (hours < "10") { hours = "0" + hours; }
                        if (minutes < "10") { minutes = "0" + minutes; }
                        if (seconds < "10") { seconds = "0" + seconds; }
                        $(".days"+index).html("<b>"+days+"</b>" + "<span>D</span>");
                        $(".hours"+index).html("<b>"+hours+"</b>"  + "<span>H</span>");
                        $(".minutes"+index).html("<b>"+minutes+"</b>"  + "<span>M</span>");
                        $(".seconds"+index).html("<b>"+seconds+"</b>"  + "<span>S</span>");
                        $(".expired"+index).find('a').removeAttr('href');
                        //that.$emit('data-sent', {endTime:endTime, days:days});
                        if(days < 0){
                            $(".expired"+index).hide();
                        }
                    }else if(now > start_in_date){
                        $(".expired"+index).find('a').attr('href', attr);
                        $(".dynamicdatetile"+index).text('Campaign Ending In');
                        var endTime = (Date.parse(that.end_date) / 1000);
                        var timeLeft = endTime - now;
                        var days = Math.floor(timeLeft / 86400); 
                        var hours = Math.floor((timeLeft - (days * 86400)) / 3600);
                        var minutes = Math.floor((timeLeft - (days * 86400) - (hours * 3600 )) / 60);
                        var seconds = Math.floor((timeLeft - (days * 86400) - (hours * 3600) - (minutes * 60)));
                        if (hours < "10") { hours = "0" + hours; }
                        if (minutes < "10") { minutes = "0" + minutes; }
                        if (seconds < "10") { seconds = "0" + seconds; }
                        $(".days"+index).html("<b>"+days+"</b>" + "<span>D</span>");
                        $(".hours"+index).html("<b>"+hours+"</b>"  + "<span>H</span>");
                        $(".minutes"+index).html("<b>"+minutes+"</b>"  + "<span>M</span>");
                        $(".seconds"+index).html("<b>"+seconds+"</b>"  + "<span>S</span>");
                        //that.$emit('data-sent', {endTime:endTime, days:days});
                        if(days < 0){
                            $(".expired"+index).hide();
                        }
                    }
                    
                    
               
                }
            }
            if(that.end_date){
                setInterval(function() {  makeTimer();   }, 1000);
            }
    
        },
    },
	mounted(){
        let that = this;
        if(that.end_date){
            this.loadMethod();
        }
        
    }
}
</script>