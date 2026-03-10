@php
    $states = App\Models\State::latest()->get();
    $ptypes = App\Models\PropertiType::latest()->get();

@endphp
<style>
    .banner-section {
    position: relative;
    background-position: bottom center;
    padding-top: 150px;
    padding-bottom: 60px;
    background: no-repeat;

}

.banner-section:before{
  position: absolute;
  content: '';
  background-color: #f8dede;
  width: 100%;
  height: 100%;
  left: 0px;
  top: 0px;
  opacity: 0.1;
}
.banner-section .content-box h2 {
    position: relative;
    display: block;
    font-size: 55px;
    line-height: 65px;
    color: #ffffff;
    font-weight: 700;
    margin-bottom: 10px;
    -webkit-text-stroke: 0.5px #301934;
}
</style>

<section class="banner-section" style="background-image: url({{ asset('./frontend/assets/images/banner/BannerHouse.png') }});}">
    <div class="auto-container">
        <div class="inner-container">
            <div class="content-box centred">
                <h2>The Property Solution</h2>
                <p>Find new & featured property located in your local city.</p>
            </div>
            <div class="search-field">
                <div class="tabs-box">
                    <div class="tab-btn-box">
                        <ul class="clearfix tab-btns tab-buttons centred">
                            <li class="tab-btn active-btn" data-tab="#tab-1">BUY</li>
                            <li class="tab-btn" data-tab="#tab-2">RENT</li>
                        </ul>
                    </div>
                    <div class="tabs-content info-group">
                        <div class="tab active-tab" id="tab-1">
                            <div class="inner-box">
                                <div class="top-search">

                                    <form action="{{ route('buy.property.search') }}" method="post"
                                        class="search-form">
                                        @csrf

                                        <div class="clearfix row">
                                            <div class="col-lg-4 col-md-12 col-sm-12 column">
                                                <div class="form-group">
                                                    <label>Search Property</label>
                                                    <div class="field-input">
                                                        <i class="fas fa-search"></i>
                                                        <input type="search" name="search"
                                                            placeholder="Search by Property, Location or Landmark..."
                                                            required="">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col-md-6 col-sm-12 column">
                                                <div class="form-group">
                                                    <label>Location</label>
                                                    <div class="select-box">
                                                        <i class="far fa-compass"></i>
                                                        <select name="state" class="wide">
                                                            <option data-display="Input location">Input location
                                                            </option>
                                                            @foreach ($states as $state)
                                                                <option value="{{ $state->state_name }}">
                                                                    {{ $state->state_name }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col-md-6 col-sm-12 column">
                                                <div class="form-group">
                                                    <label>Property Type</label>
                                                    <div class="select-box">
                                                        <select name="ptype_id" class="wide">
                                                            <option data-display="All Type">All Type</option>
                                                            @foreach ($ptypes as $type)
                                                                <option value="{{ $type->type_name }}">
                                                                    {{ $type->type_name }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="search-btn">
                                            <button type="submit"><i class="fas fa-search"></i>Search</button>
                                        </div>
                                    </form>
                                </div>






                            </div>
                        </div>
                        <div class="tab" id="tab-2">
                            <div class="inner-box">
                                <div class="top-search">
                                    <form action="{{ route('rent.property.search') }}" method="post" class="search-form">
                                        @csrf
                                        <div class="clearfix row">
                                            <div class="col-lg-4 col-md-12 col-sm-12 column">
                                                <div class="form-group">
                                                    <label>Search Property</label>
                                                    <div class="field-input">
                                                        <i class="fas fa-search"></i>
                                                        <input type="search" name="search" placeholder="Search by Property, Location or Landmark..." required="">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col-md-6 col-sm-12 column">
                                                <div class="form-group">
                                                    <label>Location</label>
                                                    <div class="select-box">
                                                        <i class="far fa-compass"></i>
                                                        <select name="state" class="wide">
                                                            <option data-display="Input location">Input location
                                                            </option>
                                                            @foreach($states as $state)
   <option value="{{ $state->state_name }}">{{ $state->state_name }}</option>
   @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col-md-6 col-sm-12 column">
                                                <div class="form-group">
                                                    <label>Property Type</label>
                                                    <div class="select-box">
                                                         <select name="ptype_id" class="wide">
                                                            <option data-display="All Type">All Type</option>
                                                             @foreach($ptypes as $type)
   <option value="{{ $type->type_name }}">{{ $type->type_name }}</option>
   @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="search-btn">
                                            <button type="submit"><i class="fas fa-search"></i>Search</button>
                                        </div>
                                    </form>
                                </div>




                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
