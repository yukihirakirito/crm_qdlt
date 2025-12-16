<template>
<div class="form-info">
    <loading :active.sync="isLoading" :can-cancel="false" :is-full-page="true"></loading>

    <div class="modal-body">
        <div class="custom-form-group">
            <h6 style="font-weight: bold">Thông tin chung sinh viên</h6>
            <div class="custom-detail">
                <div class="w-50">
                    <b-form-group
                        id="input-group-1"
                        label="Mã sinh viên"
                        label-for="input-name"
                    >
                        <b-form-input disabled id="input-masv" v-model="selected.dataStudent.student_code">
                        </b-form-input>
                    </b-form-group>
                    <b-form-group
                        disabled
                        id="input-group-1"
                        label="Họ và tên"
                        label-for="input-name"
                    >
                        <b-form-input disabled id="input-name" v-model="selected.dataStudent.fullname" type="text">
                        </b-form-input>
                    </b-form-group>
                    <b-form-group
                        id="input-group-1"
                        label="Ngày/Tháng/Năm"
                        label-for="input-date"
                    >
                        <b-form-input id="input-date"
                            disabled
                            v-model="selected.dataStudent.dob"
                            :date-format-options="{
                            year: 'numeric',
                            month: 'numeric',
                            day: 'numeric',
                            }" 
                            type="date"
                        >
                        </b-form-input>
                    </b-form-group>
                    <b-form-group
                        id="input-group-1"
                        label="Giới tính"
                        label-for="input-date"
                    >
                        <b-form-input disabled  v-model="checkGenderStudent"></b-form-input>
                    </b-form-group>
        
                    <b-form-group
                        id="input-group-1"
                        label="CCCD/Mã định danh"
                        label-for="input-cccd"
                    >
                        <b-form-input
                            id="input-cccd"
                            disabled
                            v-model="selected.dataStudent.cccd"
                            :state="validateCCCD(selected.dataStudent.cccd)"
                            type="text"
                            maxlength="12"
                            pattern="[0-9]{12}"
                            required
                        >
                        </b-form-input>
                    </b-form-group>
                    <b-form-group
                        id="input-group-1"
                        label="Dân tộc"
                        label-for="input-kinh"
                    >
                        <b-form-input disabled  v-model="selectedEthnicName"></b-form-input>
                    </b-form-group>
                    <b-form-group
                        id="input-group-1"
                        label="Quốc tịch"
                        label-for="input-kinh"
                        >
                        <b-form-input
                            disabled
                            type="text"
                            id="inline-form-input-sdt"
                            v-model="selectedCountryName"
                            required>
                        </b-form-input>
                    </b-form-group>
                </div>
                <div class="custom-border"></div>
                <div class="w-50">
                    <b-form-group
                        id="input-group-1"
                        label="Email cá nhân"
                        label-for="inline-form-input-email"
                    >
                        <b-form-input
                            id="inline-form-input-email"
                            v-model="selected.dataStudent.email"
                            :state="isValidStudentEmail"
                            placeholder="nguyenvana@gmail.com"
                            trim
                        >
                        </b-form-input>
                    </b-form-group>
                    <b-form-group
                        id="input-group-1"
                        label="Email poly"
                        label-for="input-emailpoly"
                    >
                        <b-form-input disabled id="input-emailpoly" v-model="selected.dataStudent.user_email" type="text"></b-form-input>
                    </b-form-group>
                    <b-form-group
                        id="input-group-1"
                        label="SĐT"
                        label-for="tel"
                    >
                        <b-form-input
                            type="tel"
                            id="inline-form-input-sdt"
                            v-model="selected.dataStudent.telephone"
                            :state="validateSDT(selected.dataStudent.telephone)"
                            placeholder="Số Điện Thoại"
                            maxlength="10"
                            pattern="[0-9]{10}"
                            required
                        >
                        </b-form-input>
                    </b-form-group>
                    <b-form-group
                        id="input-group-1"
                        label="Mã số BHYT"
                        label-for="input-cha"
                    >
                        <b-form-input
                            id="input-cha"
                            v-model="selected.dataStudent.bhxh_code"
                            maxlength="10"
                            pattern="[0-9]{10}">
                        </b-form-input>
                    </b-form-group>
                    <b-form-group
                        id="input-group-1"
                        label="Thời gian tham gia BHYT gần nhất"
                        label-for="input-date"
                    >
                        <b-form-input id="input-date"
                            v-model="selected.dataStudent.nearest_time_bhyt"
                            :date-format-options="{
                                year: 'numeric',
                                month: 'numeric',
                                day: 'numeric',
                            }" 
                            type="date"
                        >
                        </b-form-input>
                    </b-form-group>
                    <b-form-group
                        id="input-group-kcb"
                        label="Đơn vị đăng ký Khám/Chữa bệnh"
                        label-for="input-kcb"
                    >
                        <select
                            ref="dv_kcb"
                            class="selectpicker"
                            data-live-search="true"
                            id="dv_kcb"
                            style="max-width:100%"
                            v-model="selected.dataStudent.kcb_code"
                        >
                            <option :value="null" selected>--- Đăng ký nơi Khám/Chữa bệnh ---</option>
                            <option
                                v-for="dvKcb in dvKcbs"
                                :value="dvKcb.kcb_code" 
                                :key="dvKcb.kcb_code"
                            >
                                {{ dvKcb.kcb_code }} - {{ dvKcb.kcb_name }}
                            </option>
                        </select>
                    </b-form-group>
                    <b-form-group
                        id="input-group-house-hold-relationship"
                        label="Mối quan hệ của SV tham gia BHYT với chủ hộ"
                        label-for="input-cha"
                    >
                        <b-form-select v-model="selected.dataStudent.household_relationship">
                            <option :value="null" selected>Chọn mối quan hệ</option>
                            <option v-for="(relationship,index) in household_relationship" :key="'household_' + index" :value="relationship.name">
                            {{ relationship.name }}
                            </option>
                        </b-form-select>
                    </b-form-group>
                </div>
            </div>
        </div>
    
        <div class="custom-form-group">
            <div class="custom-detail">
            <div class="w-50">
                <h6 style="font-weight: bold">Nơi đăng ký giấy khai sinh</h6>
                <b-form-group
                id="input-group-1"
                label="Tỉnh/Thành phố"
                label-for="input-city"
                >
                <select
                    ref="student_bc_province"
                    id="student_bc_province"
                    class="selectpicker"
                    v-model="selected.dataStudent.bc_province_id"
                    data-live-search="true"
                >
                    <option :value="null" selected>Tỉnh/Thành Phố</option>
                    <option v-for="options in options.bc_province_id" 
                        :key="'district_contry__' + options.province_code" :value="options.province_code">
                        {{ options.province_name  }}
                    </option>
                </select>
                </b-form-group>
                <b-form-group
                id="input-group-1"
                label="Quận/Huyện"
                label-for="input-district"
                >
                    <b-form-select
                    v-model="selected.dataStudent.bc_district_id" 
                    :disabled="!selected.dataStudent.bc_province_id">
                    <option :value="null" selected>Quận/Huyện</option>
                    <option v-for="options in getListDistrict(selected.dataStudent.bc_province_id)" 
                        :key="options.district_code" :value="options.district_code">
                        {{ options.district_name  }}
                    </option>
                    </b-form-select>
                </b-form-group>
                <b-form-group
                id="input-group-1"
                label="Xã/Phường"
                label-for="input-ward"
                >
                <b-form-select
                    v-model="selected.dataStudent.bc_subdistrict_id"
                    :disabled="!selected.dataStudent.bc_district_id">
                    <option :value="null" selected>Xã/Phường</option>
                    <option v-for="options in getListSubDistrict(selected.dataStudent.bc_district_id)" 
                        :value="options.subdistrict_code" 
                        :key="'subdistric__contry_' + options.subdistrict_code">
                        {{ options.subdistrict_name  }}
                    </option>
                </b-form-select>
                </b-form-group>
            </div>

            <div class="custom-border"></div>


            <div class="w-50">
                <h6 style="font-weight: bold">Hộ khẩu thường trú</h6>
                <b-form-group
                id="input-group-1"
                label="Tỉnh/Thành phố"
                label-for="input-city"
                >
                <select
                    ref="location_living_province_id"
                    class="selectpicker"
                    v-model="selected.dataStudent.location_living_province_id"
                    data-live-search="true">
                    <option :value="null" selected>Tỉnh/Thành Phố</option>
                    <option v-for="options in options.location_living_province_id" 
                    :key="'location_living_province_id' + options.province_code" :value="options.province_code">
                        {{ options.province_name  }}
                    </option>
                </select>
                </b-form-group>
                <b-form-group
                id="input-group-1"
                label="Quận/Huyện"
                label-for="input-district"
                >
                <b-form-select
                    v-model="selected.dataStudent.location_living_district_id" 
                    :disabled="!selected.dataStudent.location_living_province_id">
                    <option :value="null" selected>Quận/Huyện</option>
                    <option v-for="options in getListDistrict(selected.dataStudent.location_living_province_id)" 
                    :key=" 'location_living_' + options.district_code" :value="options.district_code">
                        {{ options.district_name  }}
                    </option>
                </b-form-select>
                </b-form-group>
                <b-form-group
                id="input-group-1"
                label="Xã/Phường"
                label-for="input-ward"
                >
                <b-form-select
                    v-model="selected.dataStudent.location_living_subdistrict_id"
                    :disabled="!selected.dataStudent.location_living_district_id">
                    <option :value="null" selected>Xã/Phường</option>
                    <option v-for="options in getListSubDistrict(selected.dataStudent.location_living_district_id)" 
                    :value="options.subdistrict_code" 
                    :key="'living_district_' + options.subdistrict_code">
                        {{ options.subdistrict_name  }}
                    </option>
                </b-form-select>
                </b-form-group>
                <b-form-group
                id="input-group-1"
                label="Địa chỉ số nhà/đường phố/thôn xóm"
                label-for="input-ward"
                >
                <b-form-input id="input-ward" v-model="selected.dataStudent.address">
                </b-form-input>
                </b-form-group>
                </div>
            </div>
        </div>

        <div class="custom-form-group">
            <h6 style="font-weight: bold">Thông tin về chủ hộ</h6>
            <div class="custom-detail">
                <div class="w-50">
                    <b-form-group
                        id="input-group-1"
                        label="Họ và tên chủ hộ"
                        label-for="input-name"
                    >
                        <b-form-input id="input-name" v-model="selected.household.fullname" @input="capitalizeFirstLetter" type="text"></b-form-input>
                    </b-form-group>
                    <b-form-group
                        id="input-group-1"
                        label="Ngày/Tháng/Năm"
                        label-for="input-dateTime"
                    >
                        <b-form-input id="input-dateTime"
                            v-model="selected.household.dob" 
                            :date-format-options="{
                            year: 'numeric',
                            month: 'numeric',
                            day: 'numeric',
                            }" 
                            type="date"
                        >
                        </b-form-input>
                    </b-form-group>
                    <b-form-group
                        id="input-group-1"
                        label="Giới tính"
                        label-for="input-date"
                    >
                        <b-form-select
                            v-model="selected.household.gender"
                            name="formDataHousehold_gender"
                            id="formDataHousehold_gender"
                            required
                        >
                            <option :value="1">Nam</option>
                            <option :value="0">Nữ</option>
                            <option :value="-1">Khác</option>
                        </b-form-select>
                    </b-form-group>
        
                    <b-form-group
                        id="input-group-household-nationality"
                        label="Quốc tịch"
                        label-for="input-nationality"
                    >
                    <select
                        v-model="selected.household.country_code"
                        ref="household_nationality"
                        id="household_nationality"
                        data-live-search="true"
                        class="selectpicker"
                    >
                        <option :value="null">--chưa chọn--</option>
                        <option
                            v-for="(country, index) in countries"
                            :value="country.country_code"
                            :key="'country__' + index"
                        >
                            {{ country.country_name }}
                        </option>
                    </select>
                    </b-form-group>
                </div>
                <div class="custom-border"></div>
                <div class="w-50">
                    <b-form-group
                        id="input-group-household-ethenic"
                        label="Dân tộc"
                        label-for="input-kinh"
                    >
                        <select
                            ref="household_ethenic"
                            id="household_ethenic"
                            class="selectpicker"
                            v-model="selected.household.ethnic_code"
                            data-live-search="true"
                        >
                            <option :value="null">--chưa chọn--</option>
                            <option
                                v-for="ethnic in list_ethnic"
                                :value="ethnic.ethnic_code"
                                :key="'member_other_ethnic_' + ethnic.id"
                            >
                                {{ ethnic.ethnic_name }}
                            </option>
                        </select>
                    </b-form-group>
        
                    <b-form-group
                        id="input-group-1"
                        label="CMT/CCCD"
                        label-for="input-CMT"
                    >
                        <b-form-input
                            type="text"
                            id="inline-form-input-student_cccd"
                            placeholder="Căn cước công dân"
                            v-model="selected.household.cccd"
                            :state="validateCCCD(selected.household.cccd)"
                            maxlength="12"
                            pattern="[0-9]{12}"
                            required>
                        </b-form-input>
                    </b-form-group>
                    
                    <b-form-group
                        id="input-group-household-phone"
                        label="SĐT"
                        label-for="inline-form-input-sdt"
                    >
                        <b-form-input
                            type="tel"
                            id="household-form-input-sdt"
                            v-model="selected.household.telephone"
                            :state="validateSDT(selected.household.telephone)"
                            placeholder="Số Điện Thoại"
                            maxlength="10"
                            pattern="[0-9]{10}"
                            required>
                        </b-form-input>
                    </b-form-group>
                </div>
            </div> 
        </div>
    
        <div class="custom-form-group">
            <div class="custom-detail">
            <div class="w-100">
                <h6 style="font-weight: bold">Nơi đăng ký giấy khai sinh của chủ hộ</h6>
                <b-form-group
                    id="input-group-household-province"
                    label="Tỉnh/Thành phố"
                    label-for="input-cityy"
                >
                <select
                    ref="household_bc_province"
                    id="household_bc_province"
                    class="selectpicker"
                    v-model="selected.household.bc_province_id"
                    data-live-search="true">
                    <option :value="null" selected>Tỉnh/Thành Phố</option>
                    <option v-for="options in list_provinces" 
                    :value="options.province_code" 
                    :key="'bc_province_' + options.province_code">
                        {{ options.province_name  }}
                    </option>
                </select>
                </b-form-group>
                <b-form-group
                    id="input-group-1"
                    label="Quận/Huyện"
                    label-for="input-districtt"
                >
                <b-form-select
                    v-model="selected.household.bc_district_id"
                    :disabled="!selected.household.bc_province_id">
                    <option :value="null" selected>Quận/Huyện</option>
                    <option v-for="options in getListDistrict(selected.household.bc_province_id)" 
                    :key="options.district_code + '_bc_province'" :value="options.district_code">
                        {{ options.district_name  }}
                    </option>
                </b-form-select>
                </b-form-group>
                <b-form-group
                id="input-group-1"
                label="Xã/Phường"
                label-for="input-wardd"
                >
                <b-form-select 
                    v-model="selected.household.bc_subdistrict_id"
                    :disabled="!selected.household.bc_district_id">
                    <option v-for="options in getListSubDistrict(selected.household.bc_district_id)" 
                    :value="options.subdistrict_code" 
                    :key="'household_bc_district_' + options.subdistrict_code">
                        {{ options.subdistrict_name  }}
                    </option>
                </b-form-select>
                </b-form-group>
            </div>
    
            </div>
        </div>

        <div class="custom-form-group" v-if="selected.family_member_other.length > 0">
            <div
                class="form_wrapper"
                v-for="(member, index) in selected.family_member_other"
                :key="'member_' + index"
            >
            <div class="custom-style-student">
                <h6>
                <strong>Thông tin về thành viên khác (theo thứ tự sổ HK)</strong>
                </h6>
            </div>
    
            <div class="custom-detail">
                <div class="w-50">
                <b-form-group
                id="input-group-1"
                label="Số thứ tự trong HK:"
                label-for="input-stt"
                >
                    <b-form-input id="input-stt" v-model="member.order_registation_book">
                    </b-form-input>
                </b-form-group>
    
                <b-form-group
                    id="input-group-1"
                    label="Họ và tên:"
                    label-for="input-fullname"
                    >
                    <b-form-input id="input-fullname" v-model="member.fullname" @input="capitalizeFirstLetter">
                    </b-form-input>
                    </b-form-group>
    
                <b-form-group
                    id="input-group-1"
                    label="Giới tính"
                    label-for="input-date-BC"
                    >
                    <b-form-select
                    name="formDataMember_gender"
                    id="formDataMember_gender"
                    v-model="member.gender"
                    required
                    >
                    <option :value="1">Nam</option>
                    <option :value="0">Nữ</option>
                    <option :value="-1">Khác</option>
                    </b-form-select>
                </b-form-group>
    
                <b-form-group
                    id="input-group-1"
                    label="Ngày/tháng/năm :"
                    label-for="input-date"
                    >
                    <b-form-input id="input-date" v-model="member.dob"
                    :date-format-options="{
                    year: 'numeric',
                    month: 'numeric',
                    day: 'numeric',
                    }"
                    type="date"
                    >
                    </b-form-input>
                </b-form-group>
    
                <b-form-group
                    id="input-group-1"
                    label="Quốc tịch"
                    label-for="inline-form-input-nation"
                >
                    <select
                        ref="member_nationality"
                        id="member_nationality"
                        class="selectpicker"
                        v-model="member.country_code"
                        data-live-search="true">
                        <option :value="null">--chưa chọn--</option>
                        <option
                            v-for="(country, index) in countries"
                            :value="country.country_code"
                            :key="index + '_country'"
                        >
                            {{ country.country_name }}
                        </option>
                    </select>
                </b-form-group>
                </div>
    
                <div class="w-50">
                <b-form-group
                    id="form-input-student-cccd"
                    label="Căn cước công dân :"
                    label-for="input-bc-cccd"
                >
                    <b-form-input
                        type="text"
                        id="input-student-cccd"
                        placeholder="Căn cước công dân"
                        v-model="member.cccd"
                        :state="validateCCCD(member.cccd)"
                        maxlength="12"
                        pattern="[0-9]{12}"
                        required
                    >
                    </b-form-input>
                </b-form-group>
    
                <b-form-group
                    id="input-group-member-phone"
                    label="SĐT"
                    label-for="input-sdt_bc"
                >
                    <b-form-input
                        type="tel"
                        id="member-form-input-sdt"
                        v-model="member.telephone"
                        :state="validateSDT(member.telephone)"
                        placeholder="Số Điện Thoại"
                        maxlength="10"
                        pattern="[0-9]{10}"
                        required
                    >
                    </b-form-input>
                </b-form-group>
    
                <b-form-group
                    id="form-input-member-bhxh-code"
                >
                    <label for="inline-form-input-mã bảo hiểm">Mã số BHXH 
                        <b-link
                            href="https://baohiemxahoi.gov.vn/tracuu/Pages/tra-cuu-ho-gia-dinh.aspx"
                            class="link-direct"
                            target="_blank"
                        >
                            Link tra cứu
                        </b-link>
                    </label>
    
                    <b-form-input 
                        id="member-input-bhxh-code"
                        placeholder="Nhập mã số bảo hiểm"
                        v-model="member.bhxh_code"
                        maxlength="10"
                        pattern="[0-9]{10}"
                    >
                    </b-form-input>
                </b-form-group>
    
                <b-form-group
                    id="input-group-household-relationship"
                    label="Mối quan hệ với chủ hộ"
                    label-for="inline-form-input-mối quan hệ với chủ hộ"
                >
                    <b-form-select v-model="member.household_relationship">
                        <option :value="null" selected>Chọn mối quan hệ</option>
                        <option v-for="(relationship,index) in household_relationship" :key="'member_household_relationship_' + index" :value="relationship.name">
                        {{ relationship.name }}
                        </option>
                    </b-form-select>
                </b-form-group>
    
                <b-form-group
                    id="input-group-member-ethnicity"
                    label="Dân tộc"
                    label-for="input-kinh"
                >
                    <select
                        v-model="member.ethnic_code"
                        data-live-search="true"
                        ref="member_ethnicity"
                        id="member_ethnicity"
                        class="selectpicker"
                    >
                        <option :value="null">--chưa chọn--</option>
                        <option
                            v-for="ethnic in list_ethnic"
                            :value="ethnic.ethnic_code"
                            :key="'member_other_ethnic_' + ethnic.id"
                        >
                            {{ ethnic.ethnic_name }}
                        </option>
                    </select>
                </b-form-group>
                </div>
            </div>
            <b-form-group id="input-group-member-province" label-for="inline-form-input-Nơi đăng ký giấy khai sinh">
                <h6><strong>Nơi đăng ký giấy khai sinh thành viên thứ</strong></h6>
                <b-form-group
                    id="input-group-member-province"
                    label="Tỉnh/Thành phố"
                >
                    <select
                        ref="member_bc_province_id"
                        class="selectpicker"
                        v-model="member.bc_province_id"
                        data-live-search="true"
                    >
                        <option :value="null" selected>Tỉnh/Thành Phố</option>
                        <option v-for="options in list_provinces" 
                        :value="options.province_code" 
                        :key="options.province_code + 'options_member_bc_province'">
                            {{ options.province_name  }}
                        </option>
                    </select>
                </b-form-group>
    
                <b-form-group
                    id="input-group-member-district"
                    label="Quận/Huyện"
                >
                    <b-form-select 
                        v-model="member.bc_district_id"
                        :disabled="!member.bc_province_id">
                        <option :value="null" selected>Quận/Huyện</option>
                        <option v-for="options in getListDistrict(member.bc_province_id)" 
                        :key="'member_' + options.district_code" :value="options.district_code">
                            {{ options.district_name  }}
                        </option>
                    </b-form-select>
                </b-form-group>
    
                <b-form-group
                    id="input-group-member-subdistrict"
                    label="Xã/Phường"
                >
                    <b-form-select
                        v-model="member.bc_subdistrict_id"
                        :disabled="!member.bc_district_id">
                        <option v-for="options in getListSubDistrict(member.bc_district_id)" 
                        :value="options.subdistrict_code" 
                        :key="'member_bc_district_' + options.subdistrict_code">
                            {{ options.subdistrict_name  }}
                        </option>
                    </b-form-select>
                </b-form-group>
            </b-form-group>
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <button
            type="button"
            class="btn btn-secondary"
            data-dismiss="modal"
            @click="closeModal"
            >
            Hủy bỏ
        </button>
        <button type="button"
            class="btn btn-primary"
            @click="btnUpdateStudentDetail">
            Lưu lại
        </button>
    </div>
</div>
</template>
<script>
import Loading from "vue-loading-overlay";
import "vue-loading-overlay/dist/vue-loading.css";
export default{
    props:["bhytId"],
    components: {
        Loading
    },
    data(){
        return {
            bhyt_register_id: null,
            is_loading: false,
            countries: [],
            list_ethnic: [],
            list_provinces: [],
            list_district: [],
            list_subdistrict: [],
            dvKcbs: [],
            isValidStudentEmail: false,
            options: {
                location_living_province_id: [],
                location_living_district_id: [],
                location_living_subdistrict_id: [],
                bc_province_id: [],
                bc_district_id: [],
                bc_subdistrict_id: [],
                ethnic_code: [],
                provinces:  [],
            },
            selected: {
                dataStudent :{
                    id:"",
                    student_code:"",
                    fullname: "",
                    telephone:"",
                    email:"",
                    user_email:"",
                    address:"",
                    bhxh_code:"",
                    dob:"",
                    cccd:"",
                    gender:"",
                    ethnic_code:"",
                    household_relationship:"",
                    country_code:"",
                    location_living_province_id:"",
                    location_living_district_id:"",
                    location_living_subdistrict_id:"",
                    bc_province_id: "",
                    bc_district_id: "",
                    bc_subdistrict_id: "",
                    created_at: "",
                    updated_at:"",
                    note:"",
                    dantoc:"",
                    user_address:"",
                    student_note:"",
                    kcb_code: ""
                },
                household: {
                    fullname: null,
                    gender: null,
                    DOB: null,
                    cccd: null,
                    ethnic_code : null,
                    country_code: null,
                    telephone: null,
                    bhxh_code: null,
                    bc_province_id: null,
                    bc_district_id: null,
                    bc_subdistrict_id: null,
                    order_registation_book: null,
                    household_relationship: null,
                },
                family_member_other: [],
            },
            household_relationship: [
                { code: "bo", name: "Bố" },
                { code: "me", name: "Mẹ" },
                { code: "vo", name: "Vợ" },
                { code: "chong", name: "Chồng" },
                { code: "con", name: "Con" },
                { code: "chau", name: "Cháu" },
                { code: "anh", name: "Anh" },
                { code: "em", name: "Em" },
                { code: "toi", name: "Tôi là chủ hộ" },
            ],
        }
    },
    watch : {
        "bhytId" : function(){
            if(!this.bhytId) return;
            this.bhyt_register_id = this.bhytId;
        },
        "bhyt_register_id" : function(){
            if(!this.bhyt_register_id) return;
            this.getDataFamilyStudentRegister();
            this.getDvKcbs();
        },

        "selected.dataStudent.email": function () {
            this.checkValidateEmail();
        },
        "selected.dataStudent.bc_province_id": function () {
            this.getInfoDistrict();
        },
        'selected.family_member_other': {
            handler(newVal) {
                newVal.forEach(member => {
                member.fullname = member.fullname.toLowerCase().replace(/(^|\s)\S/g, (l) => l.toUpperCase());
                });
            },
            deep: true
        },
    },
    computed: {
        selectedCountryName() {
            const selectedCountry = this.countries.find(country => country.country_code === this.selected.dataStudent.country_code);
            return selectedCountry ? selectedCountry.country_name : null;
        },
        selectedEthnicName() {
            const ethnicName = this.options.ethnic_code.find(ethnic => ethnic.value === this.selected.dataStudent.ethnic_code);
            return ethnicName ? ethnicName.text : null;
        },
        checkGenderStudent() {
            switch (this.selected.dataStudent.gender) {
                case 1:
                return 'Nam';
                case 0:
                return 'Nữ';
                case -1:
                return 'Khác';
                default:
                return '';
            }
        }
    },
    created(){
        this.getInfoCountryCode();
        this.getInfoSubDistrict();
        this.getInfoDistrict();
        this.getInfoEthnic();
        this.getDetailInforProvince();
        this.getDetailNation();
    },
    updated() {
        $(this.$refs.dv_kcb).selectpicker('refresh');
        $(this.$refs.student_bc_province).selectpicker('refresh');
        $(this.$refs.location_living_province_id).selectpicker('refresh');
        $(this.$refs.household_bc_province).selectpicker('refresh');
        $(this.$refs.member_bc_province_id).selectpicker('refresh');
        $(this.$refs.household_ethenic).selectpicker('refresh');
        $(this.$refs.member_ethnicity).selectpicker('refresh');
        $(this.$refs.household_nationality).selectpicker('refresh');
        $(this.$refs.member_nationality).selectpicker('refresh');
    },
    methods:{
        async getDataFamilyStudentRegister(){
            this.is_loading = true;
            await axios
            .get("/api/v1/bhyt-api/get-data-family", { params: {"id": this.bhyt_register_id} })
            .then((res) => {
                this.selected.dataStudent = res.dataStudent;
                this.selected.household = res.household;
                this.selected.family_member_other = res.family_member_other;
                this.is_loading = false;
            })
            .catch((err) => {
                this.is_loading = false;
            });
        },
        getDvKcbs() {
            this.isLoading = true;
            axios.get("/api/v1/bhyt-api/get-dvKcb-batched", { params : { "id": this.bhyt_register_id }})
                .then((res) => {
                    this.dvKcbs = res.data;
                    this.isLoading = false;
                })
                .catch((err) => {
                    this.isLoading = false;
                });
        },
        getInfoCountry() {
            this.is_loading = true;
            axios
            .get("/api/bhyt/getInfoCountry")
            .then((res) => {
                this.countries = res.countries;
                this.is_loading = false;
            })
            .catch((err) => {
                this.is_loading = false;
            });
        },
        getInfoCountryCode() {
            this.is_loading = true;
            axios
            .get("/api/v1/bhyt-api/getCountryCode")
            .then((res) => {
                this.countries = res.data;
                this.is_loading = false;
            })
            .catch((err) => {
                this.is_loading = false;
            });
        },
        
        getInfoEthnic() {
            this.is_loading = true;
            axios
            .get("/api/v1/bhyt-api/getInfoEthnic")
            .then((res) => {
                this.list_ethnic = res.list_ethnic;
                this.is_loading = false;
            })
            .catch((err) => {
                this.is_loading = false;
            });
        },

        /**
         * @description: lấy danh sách thành phố
         */
        getDetailInforProvince() {
            this.is_loading = true;
            axios
            .get("/api/v1/bhyt-api/get-list-info-province")
            .then((res) => {
                this.list_provinces = res.provinces;
                this.options.location_living_province_id = res.provinces;
                this.options.bc_province_id = res.provinces;
                this.is_loading = false;
            })
            .catch((err) => {
                this.is_loading = false;
                alert(`Lỗi: ${err.message}`);
            });
        },
        /**
         * @description: lấy danh sách quận huyện
         */
        getDetailInforDistrict() {
            this.is_loading = true;
            axios
            .get("/api/v1/bhyt-api/get-list-info-district")
            .then((res) => {
                this.list_district = res.district;
                this.options.location_living_district_id = res.district;
                this.options.bc_district_id = res.district;
                this.is_loading = false;
            })
            .catch((err) => {
                this.is_loading = false;
                alert(`Lỗi: ${err.message}`);
            });
        },
        /**
         * @description: lấy danh sách xã phường
         */
        getDetailInforSubdistrict() {
            this.is_loading = true;
            axios
            .get("/api/v1/bhyt-api/get-list-info-subdistrict")
            .then((res) => {
                this.list_subdistrict = res.subdistrict;
                this.options.location_living_subdistrict_id = res.subdistrict;
                this.options.bc_subdistrict_id = res.subdistrict;
                this.is_loading = false;
            })
            .catch((err) => {
                this.is_loading = false;
            });
        },

        /**
         * @description: lấy danh sách dân tộc
         */
        getDetailNation() {
            this.is_loading = true;
            axios
            .get("/api/v1/bhyt-api/get-list-info-nation")
            .then((res) => {
                this.options.ethnic_code = res.data.map(province => {
                return {
                    value: province.ethnic_code,
                    text: province.ethnic_name
                };
                });
                this.is_loading = false;
            })
            .catch((err) => {
                this.is_loading = false;
                alert(`Lỗi: ${err.message}`);
            });
        },
        /**
         * @description: tự động viết hoa chữ cái đầu
         */
        capitalizeFirstLetter() {
            this.selected.household.fullname = this.selected.household.fullname
            .toLowerCase()
            .replace(/(^|\s)\S/g, (l) => l.toUpperCase());
        },
        onDistrictChange(event) {
            this.selected.dataStudent.bc_district_id = event.target.value;
        },
        validateEmail(email){
            return email.match(
            /^(([^<>()[\]\\.,;:\s@\"]+(\.[^<>()[\]\\.,;:\s@\"]+)*)|(\".+\"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/
            );
        },
        validateSDT(telephone) {
            const isValid = /^[0-9]{10}$/.test(telephone);
            return isValid ? true : false;
        },
        validateCCCD(cccd) {
            const isValid = /^[0-9]{12}$/.test(cccd);
            return isValid ? true : false;
        },
        checkValidateCCCD(event){
            if (!this.validateCCCD(this.selected.dataStudent.cccd) 
            || !this.validateCCCD(this.selected.household.cccd) 
            || !this.validateCCCD(this.selected.family_member_other.cccd)
            || !this.validateSDT(this.selected.dataStudent.telephone) 
            || !this.validateSDT(this.selected.household.telephone) 
            || !this.validateSDT(this.selected.family_member_other.telephone)) {
                event.preventDefault();
            }
        },
        checkValidateEmail(){
            this.isValidStudentEmail = true;
            if(!this.validateEmail(this.selected.dataStudent.email))    this.isValidStudentEmail = false;
            return;
        },
        /**
         * @description: Cập nhập thông tin của sinh viên
         */
        btnUpdateStudentDetail() {
            this.isLoading = true;
            if (confirm("Xác nhận thực hiện hành động?")) { 
            let params = {
                dataStudent : this.selected.dataStudent,
                household: this.selected.household,
                familyMember: this.selected.family_member_other,
            };
            axios
                .post("/api/v1/bhyt-api/btnUpdateStudentDetail", params)
                .then((res) => {
                    this.getBhytOrderData();
                    this.isLoading = false;
                    this.$bvModal.hide("bhyt-info-detail");
                    this.showToast("success", "Cập nhập dữ liệu thành công!");
                })
                .catch((err) => {
                this.isLoading = false;
                });
            }
        },

        /**
         * @description: lấy danh sách quận huyện
         */
        getInfoDistrict() {
            this.isLoading = true;
            axios
            .get("/api/v1/bhyt-api/getInfoDistrict")
            .then((res) => {
                this.list_district = res.districts;
                this.isLoading = false;
            })
            .catch((err) => {
                this.isLoading = false;
            });
        },
        /**
         * @description: lấy danh sách xã phường
         */
        getInfoSubDistrict() {
            this.isLoading = true;
            axios
            .get("/api/v1/bhyt-api/getInfoSubDistrict")
            .then((res) => {
                this.list_sub_district = res.list_sub_district;
                this.isLoading = false;
            })
            .catch((err) => {
                this.isLoading = false;
            });
        },

        /**
         * @description: lọc danh sách quận huyện theo thành phố
         */
        getListDistrict(province_code) {
            return this.list_district.filter((district) => {
            return district.provine_code == province_code;
            });
        },

        /**
         * @description: lọc danh sách xã phường theo quận huyện
         */
        getListSubDistrict(district_code) {
            if (this.list_sub_district && Array.isArray(this.list_sub_district)) {
            return this.list_sub_district.filter((sub_district) => {
                return sub_district.district_code === district_code;
            });
            } else {
            return [];
            }
        },
        closeModal() {
            this.bhyt_register_id = null;
            this.$emit("closeModal", false);
        },
    }

}
</script>

<style scoped>
.custum-header-bhyt {
  position: absolute;
  right: 12px;
  top: 8px;
  border: none;
  background: transparent;
}
::v-deep .bootstrap-select > .dropdown-toggle.btn-light, .bootstrap-select > .dropdown-toggle.btn-secondary {
  border: 1px solid #ced4da !important;
}
::v-deep .bootstrap-select:not([class*="col-"]):not([class*="form-control"]):not(.input-group-btn) {
  width:100% !important;
}
.modal.show .modal-dialog {
  padding: 0px !important;
}
.link-direct {
  margin-left: 16px;
}
.custum-style-hould {
  display: flex;
  justify-content: space-between;
  gap: 0 15px;
}
.custom-style-student {
  display:flex;
  justify-content: space-between;
  margin-bottom: 8px;
}

:focus {
  outline: 0;
  border-color: #2260ff;
  box-shadow: 0 0 0 4px #b5c9fc;
}

.mydict div {
  display: flex;
  flex-wrap: wrap;
  margin-top: 0.5rem;
  justify-content: center;
}

.mydict input[type="radio"] {
  clip: rect(0 0 0 0);
  clip-path: inset(100%);
  height: 1px;
  overflow: hidden;
  position: absolute;
  white-space: nowrap;
  width: 1px;
}

.mydict input[type="radio"]:checked + span {
  box-shadow: 0 0 0 0.0625em #0043ed;
  background-color: #dee7ff;
  z-index: 1;
  color: #0043ed;
}

label span {
  display: block;
  cursor: pointer;
  background-color: #fff;
  padding: 0.375em .75em;
  position: relative;
  margin-left: .0625em;
  box-shadow: 0 0 0 0.0625em #b5bfd9;
  letter-spacing: .05em;
  color: #3e4963;
  text-align: center;
  transition: background-color .5s ease;
}

label:first-child span {
  border-radius: .375em 0 0 .375em;
}

label:last-child span {
  border-radius: 0 .375em .375em 0;
}

::v-deep #check-request-bhyt {
  z-index: 9999 !important;
  
}
@media screen and (max-width: 1405px) {
  .custom-repon {
    width: 100%;
    margin-bottom:4px;
  }

}

.custom-border {
  width: 1px;
  background-color: #ced4da;
}
.custom-detail{
    display: flex;
    gap: 0 30px
}
::v-deep .modal.show .modal-dialog {
    transform: none;
    width: 100%;
}
::v-deep #bhyt-info-detail .modal-body {
   max-height: calc(100vh - 150px);
   height:100%;
   overflow-y: auto;
}

.custom-form-group {
  border: 1px solid #ced4da;
  border-radius: 0.25rem;
  padding: 1rem;
  margin-bottom: 1rem;
}
.badge-warning {
  color: #ffc107;
  background: #fff;
  font-size: 11px;
}
::v-deep #check-request-bhyt .modal-content {
  width: 100%;
}
::v-deep .modal .modal-content .modal-header .close:before {
  display: none;
}
.badge-warning {
  color: #ffc107;
  background: none;
  font-size: 11px;
}
.badge-success {
  background: none;
  color:#28a745;
  font-size: 11px;
  font-weight: 500;
}
.badge-secondary {
  background: none;
  color:#6c757d;
  font-weight: 500;
  font-size: 11px;
}

table {
  text-align: center;
  font-size: 12px;

}
::v-deep table thead th{
  padding: 0.75rem 0 0.75rem 0;
  vertical-align: top;
}
::v-deep table tbody tr td {
  padding: 0.75rem 0 0.75rem 0;
  font-size: 11px;
}
</style>