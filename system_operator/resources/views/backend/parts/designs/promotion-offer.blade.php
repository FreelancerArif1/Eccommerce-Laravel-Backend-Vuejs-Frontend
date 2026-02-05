<!-- Promotional banner 1 start -->
<div class="promotional_banner promotional_banner_1">
    <p class="content_title">Promotional banner - 1</p>
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Status<span class="required">*</span></label>
        <div class="col-sm-9">
            <div class="form-check form-check-flat">
                <label class="form-check-label">
                    <input type="hidden" name="promotional_1_status" value="0">
                    <input name="promotional_1_status" type="checkbox" class="form-check-input" value="1"
                        @if (Helper::getsettings('promotional_1_status') == 1) checked @endif>Eanbled<i class="input-helper"></i><i
                        class="input-helper"></i></label>
            </div>
        </div>
    </div>
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Banner Image</label>
        <div class="col-sm-9">
            <button type="button" data-image-width="330" data-image-height="425" data-input-name="promotional_1_banner"
                data-input-type="single" class="btn btn-success initConcaveMedia">Select Image
            </button>
            @if ($promotional_1_banner = Helper::getsettings('promotional_1_banner'))
                <p class="selected_images_gallery">
                    <span>
                        <input type="hidden" value="{{ $promotional_1_banner }}" name="promotional_1_banner">
                        <img src="{{ '/' . $promotional_1_banner }}">
                        <b data-file-url="{{ $promotional_1_banner }}" class="selected_image_remove">X</b>
                    </span>
                </p>
            @endif
        </div>
    </div>
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Link Type<span class="required">*</span></label>
        <div class="col-sm-9">
            <select name="promotional_1_url_type" class="selectpicker form-control">
                <option data-tokens="internal_url" value="internal_url"
                    @if (Helper::getSettings('promotional_1_url_type') == 'internal_url') selected @endif>Internal URL
                </option>
                <option data-tokens="external_url" value="external_url"
                    @if (Helper::getSettings('promotional_1_url_type') == 'external_url') selected @endif>External URL
                </option>
            </select>
        </div>
    </div>
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Link <span class="required">*</span></label>
        <div class="col-sm-9">
            <input type="text" name="promotional_1_url" class="form-control"
                value="{{ Helper::getSettings('promotional_1_url') }}">
        </div>
    </div>
</div>
<!-- Promotional banner 1 End -->

<!-- Promotional banner 2 start -->
<div class="promotional_banner promotional_banner_2">
    <p class="content_title">Promotional banner - 2</p>
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Status<span class="required">*</span></label>
        <div class="col-sm-9">
            <div class="form-check form-check-flat">
                <label class="form-check-label">
                    <input type="hidden" name="promotional_2_status" value="0">
                    <input name="promotional_2_status" type="checkbox" class="form-check-input" value="1"
                        @if (Helper::getsettings('promotional_2_status') == 1) checked @endif>Eanbled<i class="input-helper"></i><i
                        class="input-helper"></i></label>
            </div>
        </div>
    </div>
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Banner Image</label>
        <div class="col-sm-9">
            <button type="button" data-image-width="330" data-image-height="425" data-input-name="promotional_2_banner"
                data-input-type="single" class="btn btn-success initConcaveMedia">Select Image
            </button>
            @if ($promotional_2_banner = Helper::getsettings('promotional_2_banner'))
                <p class="selected_images_gallery">
                    <span>
                        <input type="hidden" value="{{ $promotional_2_banner }}" name="promotional_2_banner">
                        <img src="{{ '/' . $promotional_2_banner }}">
                        <b data-file-url="{{ $promotional_2_banner }}" class="selected_image_remove">X</b>
                    </span>
                </p>
            @endif
        </div>
    </div>
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Link Type<span class="required">*</span></label>
        <div class="col-sm-9">
            <select name="promotional_2_url_type" class="selectpicker form-control">
                <option data-tokens="internal_url" value="internal_url"
                    @if (Helper::getSettings('promotional_2_url_type') == 'internal_url') selected @endif>Internal URL
                </option>
                <option data-tokens="external_url" value="external_url"
                    @if (Helper::getSettings('promotional_2_url_type') == 'external_url') selected @endif>External URL
                </option>
            </select>
        </div>
    </div>
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Link <span class="required">*</span></label>
        <div class="col-sm-9">
            <input type="text" name="promotional_2_url" class="form-control"
                value="{{ Helper::getSettings('promotional_2_url') }}">
        </div>
    </div>
</div>
<!-- Promotional banner 2 End -->


<!-- Promotional banner 3 start -->
<div class="promotional_banner promotional_banner_3">
    <p class="content_title">Promotional banner - 3</p>
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Status<span class="required">*</span></label>
        <div class="col-sm-9">
            <div class="form-check form-check-flat">
                <label class="form-check-label">
                    <input type="hidden" name="promotional_3_status" value="0">
                    <input name="promotional_3_status" type="checkbox" class="form-check-input" value="1"
                        @if (Helper::getsettings('promotional_3_status') == 1) checked @endif>Eanbled<i class="input-helper"></i><i
                        class="input-helper"></i></label>
            </div>
        </div>
    </div>
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Banner Image</label>
        <div class="col-sm-9">
            <button type="button" data-image-width="330" data-image-height="212"
                data-input-name="promotional_3_banner" data-input-type="single"
                class="btn btn-success initConcaveMedia">Select Image
            </button>
            @if ($promotional_3_banner = Helper::getsettings('promotional_3_banner'))
                <p class="selected_images_gallery">
                    <span>
                        <input type="hidden" value="{{ $promotional_3_banner }}" name="promotional_3_banner">
                        <img src="{{ '/' . $promotional_3_banner }}">
                        <b data-file-url="{{ $promotional_3_banner }}" class="selected_image_remove">X</b>
                    </span>
                </p>
            @endif
        </div>
    </div>
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Link Type<span class="required">*</span></label>
        <div class="col-sm-9">
            <select name="promotional_3_url_type" class="selectpicker form-control">
                <option data-tokens="internal_url" value="internal_url"
                    @if (Helper::getSettings('promotional_3_url_type') == 'internal_url') selected @endif>Internal URL
                </option>
                <option data-tokens="external_url" value="external_url"
                    @if (Helper::getSettings('promotional_3_url_type') == 'external_url') selected @endif>External URL
                </option>
            </select>
        </div>
    </div>
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Link <span class="required">*</span></label>
        <div class="col-sm-9">
            <input type="text" name="promotional_3_url" class="form-control"
                value="{{ Helper::getSettings('promotional_3_url') }}">
        </div>
    </div>
</div>
<!-- Promotional banner 3 End -->


<!-- Promotional banner 4 start -->
<div class="promotional_banner promotional_banner_4">
    <p class="content_title">Promotional banner - 4</p>
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Status<span class="required">*</span></label>
        <div class="col-sm-9">
            <div class="form-check form-check-flat">
                <label class="form-check-label">
                    <input type="hidden" name="promotional_4_status" value="0">
                    <input name="promotional_4_status" type="checkbox" class="form-check-input" value="1"
                        @if (Helper::getsettings('promotional_4_status') == 1) checked @endif>Eanbled<i class="input-helper"></i><i
                        class="input-helper"></i></label>
            </div>
        </div>
    </div>
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Banner Image</label>
        <div class="col-sm-9">
            <button type="button" data-image-width="330" data-image-height="212"
                data-input-name="promotional_4_banner" data-input-type="single"
                class="btn btn-success initConcaveMedia">Select Image
            </button>
            @if ($promotional_4_banner = Helper::getsettings('promotional_4_banner'))
                <p class="selected_images_gallery">
                    <span>
                        <input type="hidden" value="{{ $promotional_4_banner }}" name="promotional_4_banner">
                        <img src="{{ '/' . $promotional_4_banner }}">
                        <b data-file-url="{{ $promotional_4_banner }}" class="selected_image_remove">X</b>
                    </span>
                </p>
            @endif
        </div>
    </div>
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Link Type<span class="required">*</span></label>
        <div class="col-sm-9">
            <select name="promotional_4_url_type" class="selectpicker form-control">
                <option data-tokens="internal_url" value="internal_url"
                    @if (Helper::getSettings('promotional_4_url_type') == 'internal_url') selected @endif>Internal URL
                </option>
                <option data-tokens="external_url" value="external_url"
                    @if (Helper::getSettings('promotional_4_url_type') == 'external_url') selected @endif>External URL
                </option>
            </select>
        </div>
    </div>
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Link <span class="required">*</span></label>
        <div class="col-sm-9">
            <input type="text" name="promotional_4_url" class="form-control"
                value="{{ Helper::getSettings('promotional_4_url') }}">
        </div>
    </div>
</div>
<!-- Promotional banner 4 End -->

<!-- Promotional banner 5 start -->
<div class="promotional_banner promotional_banner_5">
    <p class="content_title">Promotional banner - 5</p>
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Status<span class="required">*</span></label>
        <div class="col-sm-9">
            <div class="form-check form-check-flat">
                <label class="form-check-label">
                    <input type="hidden" name="promotional_5_status" value="0">
                    <input name="promotional_5_status" type="checkbox" class="form-check-input" value="1"
                        @if (Helper::getsettings('promotional_5_status') == 1) checked @endif>Eanbled<i class="input-helper"></i><i
                        class="input-helper"></i></label>
            </div>
        </div>
    </div>
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Banner Image</label>
        <div class="col-sm-9">
            <button type="button" data-image-width="330" data-image-height="212"
                data-input-name="promotional_5_banner" data-input-type="single"
                class="btn btn-success initConcaveMedia">Select Image
            </button>
            @if ($promotional_5_banner = Helper::getsettings('promotional_5_banner'))
                <p class="selected_images_gallery">
                    <span>
                        <input type="hidden" value="{{ $promotional_5_banner }}" name="promotional_5_banner">
                        <img src="{{ '/' . $promotional_5_banner }}">
                        <b data-file-url="{{ $promotional_5_banner }}" class="selected_image_remove">X</b>
                    </span>
                </p>
            @endif
        </div>
    </div>
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Link Type<span class="required">*</span></label>
        <div class="col-sm-9">
            <select name="promotional_5_url_type" class="selectpicker form-control">
                <option data-tokens="internal_url" value="internal_url"
                    @if (Helper::getSettings('promotional_5_url_type') == 'internal_url') selected @endif>Internal URL
                </option>
                <option data-tokens="external_url" value="external_url"
                    @if (Helper::getSettings('promotional_5_url_type') == 'external_url') selected @endif>External URL
                </option>
            </select>
        </div>
    </div>
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Link <span class="required">*</span></label>
        <div class="col-sm-9">
            <input type="text" name="promotional_5_url" class="form-control"
                value="{{ Helper::getSettings('promotional_5_url') }}">
        </div>
    </div>
</div>
<!-- Promotional banner 4 End -->

<!-- Promotional banner 6 start -->
<div class="promotional_banner promotional_banner_6">
    <p class="content_title">Promotional banner - 6</p>
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Status<span class="required">*</span></label>
        <div class="col-sm-9">
            <div class="form-check form-check-flat">
                <label class="form-check-label">
                    <input type="hidden" name="promotional_6_status" value="0">
                    <input name="promotional_6_status" type="checkbox" class="form-check-input" value="1"
                        @if (Helper::getsettings('promotional_6_status') == 1) checked @endif>Eanbled<i class="input-helper"></i><i
                        class="input-helper"></i></label>
            </div>
        </div>
    </div>
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Banner Image</label>
        <div class="col-sm-9">
            <button type="button" data-image-width="330" data-image-height="212"
                data-input-name="promotional_6_banner" data-input-type="single"
                class="btn btn-success initConcaveMedia">Select Image
            </button>
            @if ($promotional_6_banner = Helper::getsettings('promotional_6_banner'))
                <p class="selected_images_gallery">
                    <span>
                        <input type="hidden" value="{{ $promotional_6_banner }}" name="promotional_6_banner">
                        <img src="{{ '/' . $promotional_6_banner }}">
                        <b data-file-url="{{ $promotional_6_banner }}" class="selected_image_remove">X</b>
                    </span>
                </p>
            @endif
        </div>
    </div>
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Link Type<span class="required">*</span></label>
        <div class="col-sm-9">
            <select name="promotional_6_url_type" class="selectpicker form-control">
                <option data-tokens="internal_url" value="internal_url"
                    @if (Helper::getSettings('promotional_6_url_type') == 'internal_url') selected @endif>Internal URL
                </option>
                <option data-tokens="external_url" value="external_url"
                    @if (Helper::getSettings('promotional_6_url_type') == 'external_url') selected @endif>External URL
                </option>
            </select>
        </div>
    </div>
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Link <span class="required">*</span></label>
        <div class="col-sm-9">
            <input type="text" name="promotional_6_url" class="form-control"
                value="{{ Helper::getSettings('promotional_6_url') }}">
        </div>
    </div>
</div>
<!-- Promotional banner 4 End -->




<!-- Offer Banner 1 Start -->
<div class="offerbanner1">
    <p class="content_title"> Offer Banner 1</p>
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Status<span class="required">*</span></label>
        <div class="col-sm-9">
            <div class="form-check form-check-flat">
                <label class="form-check-label">
                    <input type="hidden" name="header_offer_banner_status" value="0">
                    <input name="header_offer_banner_status" type="checkbox" class="form-check-input" value="1"
                        @if (Helper::getsettings('header_offer_banner_status') == 1) checked @endif>Eanbled<i class="input-helper"></i><i
                        class="input-helper"></i></label>
            </div>
        </div>
    </div>
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Banner Image</label>
        <div class="col-sm-9">
            <button type="button" data-image-width="240" data-image-height="66" data-input-name="header_offer_banner_image"
                data-input-type="single" class="btn btn-success initConcaveMedia">Select Image
            </button>

            @if ($header_offer_banner_image = Helper::getsettings('header_offer_banner_image'))
                <p class="selected_images_gallery">
                    <span>
                        <input type="hidden" value="{{ $header_offer_banner_image }}" name="header_offer_banner_image">
                        <img src="{{ '/' . $header_offer_banner_image }}">
                        <b data-file-url="{{ $header_offer_banner_image }}" class="selected_image_remove">X</b>
                    </span>
                </p>
            @endif
        </div>
    </div>
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Link Type<span class="required">*</span></label>
        <div class="col-sm-9">
            <select name="header_offer_banner_linktype" class="selectpicker form-control">
                <option data-tokens="internal_url" value="internal_url" @if (Helper::getSettings('header_offer_banner_linktype') == 'internal_url') selected @endif>
                    Internal URL</option>
                <option data-tokens="external_url" value="external_url" @if (Helper::getSettings('header_offer_banner_linktype') == 'external_url') selected @endif>
                    External URL</option>
            </select>
        </div>
    </div>
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Link <span class="required">*</span></label>
        <div class="col-sm-9">
            <input type="text" name="header_offer_banner_link" class="form-control"
                value="{{ Helper::getSettings('header_offer_banner_link') }}">
        </div>
    </div>
</div>
<!-- Offer Banner 1 End -->






<!-- Offer Banner 2 start-->
<div class="offerbanner2">
    <p class="content_title">Offer Banner 2</p>
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Status<span class="required">*</span></label>
        <div class="col-sm-9">
            <div class="form-check form-check-flat">
                <label class="form-check-label">
                    <input type="hidden" name="slider_banner_1_status" value="0">
                    <input name="slider_banner_1_status" type="checkbox" class="form-check-input" value="1"
                        @if (Helper::getsettings('slider_banner_1_status') == 1) checked @endif>Eanbled<i class="input-helper"></i><i
                        class="input-helper"></i></label>
            </div>
        </div>
    </div>
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Banner Image</label>
        <div class="col-sm-9">
            <button type="button" data-image-width="460" data-image-height="192" data-input-name="slider_banner_1_image"
                data-input-type="single" class="btn btn-success initConcaveMedia">Select Image
            </button>
            @if ($slider_banner_1_image = Helper::getsettings('slider_banner_1_image'))
                <p class="selected_images_gallery">
                    <span>
                        <input type="hidden" value="{{ $slider_banner_1_image }}" name="slider_banner_1_image">
                        <img src="{{ '/' . $slider_banner_1_image }}">
                        <b data-file-url="{{ $slider_banner_1_image }}" class="selected_image_remove">X</b>
                    </span>
                </p>
            @endif
        </div>
    </div>
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Link Type<span class="required">*</span></label>
        <div class="col-sm-9">
            <select name="slider_banner_1_linktype" class="selectpicker form-control">
                <option data-tokens="internal_url" value="internal_url"
                    @if (Helper::getSettings('slider_banner_1_linktype') == 'internal_url') selected @endif>Internal URL</option>
                <option data-tokens="external_url" value="external_url"
                    @if (Helper::getSettings('slider_banner_1_linktype') == 'external_url') selected @endif>External URL</option>
            </select>
        </div>
    </div>
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Link <span class="required">*</span></label>
        <div class="col-sm-9">
            <input type="text" name="slider_banner_1_link" class="form-control"
                value="{{ Helper::getSettings('slider_banner_1_link') }}">
        </div>
    </div>
</div>
<!-- Offer Banner 2 End-->


<!-- Offer Banner 3 start-->
<div class="offerbanner3">
    <p class="content_title">Offer Banner 3</p>
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Status<span class="required">*</span></label>
        <div class="col-sm-9">
            <div class="form-check form-check-flat">
                <label class="form-check-label">
                    <input type="hidden" name="slider_banner_2_status" value="0">
                    <input name="slider_banner_2_status" type="checkbox" class="form-check-input" value="1"
                        @if (Helper::getsettings('slider_banner_2_status') == 1) checked @endif>Eanbled<i class="input-helper"></i><i
                        class="input-helper"></i></label>
            </div>
        </div>
    </div>
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Image</label>
        <div class="col-sm-9">
            <button type="button" data-image-width="460" data-image-height="192" data-input-name="slider_banner_2_image"
                data-input-type="single" class="btn btn-success initConcaveMedia">Select Image
            </button>
            @if ($slider_banner_2_image = Helper::getsettings('slider_banner_2_image'))
                <p class="selected_images_gallery">
                    <span>
                        <input type="hidden" value="{{ $slider_banner_2_image }}" name="slider_banner_2_image">
                        <img src="{{ '/' . $slider_banner_2_image }}">
                        <b data-file-url="{{ $slider_banner_2_image }}" class="selected_image_remove">X</b>
                    </span>
                </p>
            @endif
        </div>
    </div>
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Link Type<span class="required">*</span></label>
        <div class="col-sm-9">
            <select name="slider_banner_2_linktype" class="selectpicker form-control">
                <option data-tokens="internal_url" value="internal_url"
                    @if (Helper::getSettings('slider_banner_2_linktype') == 'internal_url') selected @endif>Internal URL</option>
                <option data-tokens="external_url" value="external_url"
                    @if (Helper::getSettings('slider_banner_2_linktype') == 'external_url') selected @endif>External URL</option>
            </select>
        </div>
    </div>
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Link <span class="required">*</span></label>
        <div class="col-sm-9">
            <input type="text" name="slider_banner_2_link" class="form-control"
                value="{{ Helper::getSettings('slider_banner_2_link') }}">
        </div>
    </div>
</div>
<!-- Offer Banner 3 End -->


<!-- Offer Banner 4 Start -->
<div class="offerbanner4">
    <p class="content_title">Offer Banner 4</p>
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Status<span class="required">*</span></label>
        <div class="col-sm-9">
            <div class="form-check form-check-flat">
                <label class="form-check-label">
                    <input type="hidden" name="home_banner_status_1" value="0">
                    <input name="home_banner_status_1" type="checkbox" class="form-check-input" value="1"
                        @if (Helper::getsettings('home_banner_status_1') == 1) checked @endif>Eanbled<i class="input-helper"></i><i
                        class="input-helper"></i></label>
            </div>
        </div>
    </div>
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Banner Image</label>
        <div class="col-sm-9">
            <button type="button" data-image-width="1420" data-image-height="290" data-input-name="homepage_banner_1"
                data-input-type="single" class="btn btn-success initConcaveMedia">Select Image
            </button>
            @if ($homepage_banner_1 = Helper::getsettings('homepage_banner_1'))
                <p class="selected_images_gallery">
                    <span>
                        <input type="hidden" value="{{ $homepage_banner_1 }}" name="homepage_banner_1">
                        <img src="{{ '/' . $homepage_banner_1 }}">
                        <b data-file-url="{{ $homepage_banner_1 }}" class="selected_image_remove">X</b>
                    </span>
                </p>
            @endif
        </div>
    </div>
</div>
<!-- Offer Banner 4 Start -->


<!-- Offer Banner 5 start-->
<div class="offerbanner5">
    <p class="content_title">Offer Banner 5</p>
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Status<span class="required">*</span></label>
        <div class="col-sm-9">
            <div class="form-check form-check-flat">
                <label class="form-check-label">
                    <input type="hidden" name="home_banner_status_2" value="0">
                    <input name="home_banner_status_2" type="checkbox" class="form-check-input" value="1"
                        @if (Helper::getsettings('home_banner_status_2') == 1) checked @endif>Eanbled<i class="input-helper"></i><i
                        class="input-helper"></i></label>
            </div>
        </div>
    </div>
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Banner Image</label>
        <div class="col-sm-9">
            <button type="button" data-image-width="1420" data-image-height="290" data-input-name="homepage_banner_2"
                data-input-type="single" class="btn btn-success initConcaveMedia">Select Image
            </button>

            @if ($homepage_banner_2 = Helper::getsettings('homepage_banner_2'))
                <p class="selected_images_gallery">
                    <span>
                        <input type="hidden" value="{{ $homepage_banner_2 }}" name="homepage_banner_2">
                        <img src="{{ '/' . $homepage_banner_2 }}">
                        <b data-file-url="{{ $homepage_banner_2 }}" class="selected_image_remove">X</b>
                    </span>
                </p>
            @endif
        </div>
    </div>



    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Link Type<span class="required">*</span></label>
        <div class="col-sm-9">
            <select name="homepage_add_banner_linktype_2" class="selectpicker form-control">
                <option data-tokens="internal_url" value="internal_url"
                    @if (Helper::getSettings('homepage_add_banner_linktype_2') == 'internal_url') selected @endif>Internal URL</option>
                <option data-tokens="external_url" value="external_url"
                    @if (Helper::getSettings('homepage_add_banner_linktype_2') == 'external_url') selected @endif>External URL</option>
            </select>
        </div>
    </div>

    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Link <span class="required">*</span></label>
        <div class="col-sm-9">
            <input type="text" name="homepage_add_banner_link_2" class="form-control"
                value="{{ Helper::getSettings('homepage_add_banner_link_2') }}">
        </div>
    </div>
</div>
<!-- Offer Banner 5 start-->
