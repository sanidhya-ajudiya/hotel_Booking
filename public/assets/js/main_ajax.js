$(function () {

    var origin = window.location.origin;
    var path = window.location.pathname.split('/');
    var uRL  = origin+'/'+path[1]+'/';

    var Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000
    });

    $.ajaxSetup({
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

      // delete data common function
      function destroy_data(name,url){
        var el = name;
        var id= el.attr('data-id');
        var dltUrl = url+id;
        if(confirm('Are you Sure Want to Delete This')){
            $.ajax({
                url: dltUrl,
                type: "DELETE",
                cache: false,
                dataType: 'json',
                success: function (dataResult) {
                    if (dataResult == '1') {
                        Toast.fire({
                            icon: 'success',
                            title: 'Deleted Successfully.'
                        });
                        el.parent().parent('tr').remove();
                        setTimeout(function(){ window.location.reload();}, 1000);
                    }else{
                        Toast.fire({
                            icon: 'danger',
                            title: dataResult
                        });
                    }
                }
            });
        }
    }

    function show_formAjax_error(data){
        if(data.status == 422){
            alert(2);
            $('.error').remove();
            $.each(data.responseJSON.errors, function(i, error) {
                var el = $(document).find('[name="' + i + '"]');
                el.after($('<span class="error">' + error[0] + '</span>'));
            });
        }
    }

    // ========================================
    // script for Admin Logout
    // ========================================

    $('.admin-logout').click(function(){
        var url = $('meta[name="site-url"]').attr('content');
        $.ajax({
            url: url+'/admin/logout',
            type: 'GET',
            cache: false,
            success: function(dataResult){
                if(dataResult == '1'){
                    setTimeout(function(){
                        window.location.href = url+'/admin';
                    }, 500);
                    Toast.fire({
                        icon: 'success',
                        title: 'Logged Out Successfully.'
                    })
                }
            }
        });
    });


    // ========================================
    // script for Category module
    // ========================================

    $('#add_Category').validate({
        rules: {
            category_name: {required: true},
            category_status: {required: true},
        },
        messages: {
            category_name: {required: "Please Enter Category Name"},
            category_status: {required: "Please Enter Category Status"},
        },
        submitHandler: function(form){
            var url = $('.url').val();
            var formdata = new FormData(form);
            $.ajax({
                url: url,
                type: 'POST',
                data: formdata,
                processData: false,
                contentType: false,
                success: function(dataResult){
                    if(dataResult == '1'){
                        Toast.fire({
                            icon: 'success',
                            title: 'Added Successfully.'
                        });
                        setTimeout(function(){ window.location.href = url;}, 1000);
                    }
                },
                error: function(data){
                    if(data.status == 422){
                        $.each(data.responseJSON.errors, function(i, error){
                            var el = $(document).find('[name="' + i + '"]');
                            el.after($('<span class="error">' + error[0] + '</span>'));
                        });
                    }
                }
            });
        }
    });

    $('#update_Category').validate({
        rules: {
            category_name: {required: true},
            category_status: {required: true},
        },
        messages: {
            category_name: {required: "Please Enter Category Name"},
            category_status: {required: "Please Enter Category Status"},
        },
        submitHandler: function(form){
            var url = $('.url').val();
            var formdata = new FormData(form);
            $.ajax({
                url: url,
                type: 'POST',
                data: formdata,
                processData: false,
                contentType: false,
                success: function(dataResult){
                    if(dataResult == '1'){
                        Toast.fire({
                            icon: 'success',
                            title: 'Updated Successfully.'
                        });
                        setTimeout(function(){ window.location.href = $('.rdt-url').val();}, 1000);
                    }
                },
                error: function(data){
                    if(data.status == 422){
                        $.each(data.responseJSON.errors, function(i, error){
                            var el = $(document).find('[name="' + i + '"]');
                            el.after($('<span class="error">' + error[0] + '</span>'));
                        });
                    }
                }
            });
        }
    });

    $(document).on("click", ".delete-category", function() {
        destroy_data($(this),'category/')
    });

    // ========================================
    // script for Facility module
    // ========================================

    $('#add_facility').validate({
        rules: {
            facility_name: {required: true},
            facility_status: {required: true},
        },
        messages: {
            facility_name: {required: "Please Enter Facility Name"},
            facility_status: {required: "Please Enter Facility Status"},
        },
        submitHandler: function(form){
            var url = $('.url').val();
            var formdata = new FormData(form);
            $.ajax({
                url: url,
                type: 'POST',
                data: formdata,
                processData: false,
                contentType: false,
                success: function(dataResult){
                    if(dataResult == '1'){
                        Toast.fire({
                            icon: 'success',
                            title: 'Added Successfully.'
                        });
                        setTimeout(function(){ window.location.href = url;}, 1000);
                    }
                },
                error: function(data){
                    if(data.status == 422){
                        $.each(data.responseJSON.errors, function(i, error){
                            var el = $(document).find('[name="' + i + '"]');
                            el.after($('<span class="error">' + error[0] + '</span>'));
                        });
                    }
                }
            });
        }
    });

    $('#update_facility').validate({
        rules: {
            facility_name: {required: true},
            facility_status: {required: true},
        },
        messages: {
            facility_name: {required: "Please Enter Facility Name"},
            facility_status: {required: "Please Enter Facility Status"},
        },
        submitHandler: function(form){
            var url = $('.url').val();
            var formdata = new FormData(form);
            $.ajax({
                url: url,
                type: 'POST',
                data: formdata,
                processData: false,
                contentType: false,
                success: function(dataResult){
                    if(dataResult == '1'){
                        Toast.fire({
                            icon: 'success',
                            title: 'Updated Successfully.'
                        });
                        setTimeout(function(){ window.location.href = $('.rdt-url').val();}, 1000);
                    }
                },
                error: function(data){
                    if(data.status == 422){
                        $.each(data.responseJSON.errors, function(i, error){
                            var el = $(document).find('[name="' + i + '"]');
                            el.after($('<span class="error">' + error[0] + '</span>'));
                        });
                    }
                }
            });
        }
    });

    $(document).on("click", ".delete-facility", function() {
        destroy_data($(this),'facilities/')
    });


    // ========================================
    // script for Room module
    // ========================================

    $('#add_rooms').validate({
        rules: {
            room_name: {required: true},
            room_description: {required: true},
            room_price: {required: true},
            number_of_rooms: {required: true},
            number_of_beds: {required: true},
            max_adults: {required: true},
            max_children: {required: true},
            room_facilities: {required: true},
            room_status: {required: true},
            room_category: {required: true},
        },
        messages: {
            room_name: {required: "Please Enter Room Name"},
            room_description: {required: "Please Enter Room Description"},
            room_price: {required: "Please Enter Room Price"},
            number_of_rooms: {required: "Please Enter Number of Rooms"},
            number_of_beds: {required: "Please Enter Number of Beds"},
            max_adults: {required: "Please Enter Max Adults"},
            max_children: {required: "Please Enter Max Children"},
            room_facilities: {required: "Please Enter Room Facilities"},
            room_status: {required: "Please Enter Room Status"},
            room_category: {required: "Please Enter Room Category"},
        },
        submitHandler: function(form){
            var url = $('.url').val();
            var formdata = new FormData(form);
            $.ajax({
                url: url,
                type: 'POST',
                data: formdata,
                processData: false,
                contentType: false,
                success: function(dataResult){
                    if(dataResult == '1'){
                        Toast.fire({
                            icon: 'success',
                            title: 'Added Successfully.'
                        });
                        setTimeout(function(){ window.location.href = url;}, 1000);
                    }
                },
                error: function(data){
                    if(data.status == 422){
                        $.each(data.responseJSON.errors, function(i, error){
                            var el = $(document).find('[name="' + i + '"]');
                            el.after($('<span class="error">' + error[0] + '</span>'));
                        });
                    }
                }
            });
        }
    });

    $('#update_rooms').validate({
        rules: {
            room_name: {required: true},
            room_description: {required: true},
            room_price: {required: true},
            number_of_rooms: {required: true},
            number_of_beds: {required: true},
            max_adults: {required: true},
            max_children: {required: true},
            room_facilities: {required: true},
            room_status: {required: true},
            room_category: {required: true},
        },
        messages: {
            room_name: {required: "Please Enter Room Name"},
            room_description: {required: "Please Enter Room Description"},
            room_price: {required: "Please Enter Room Price"},
            number_of_rooms: {required: "Please Enter Number of Rooms"},
            number_of_beds: {required: "Please Enter Number of Beds"},
            max_adults: {required: "Please Enter Max Adults"},
            max_children: {required: "Please Enter Max Children"},
            room_facilities: {required: "Please Enter Room Facilities"},
            room_status: {required: "Please Enter Room Status"},
            room_category: {required: "Please Enter Room Category"},
        },
        submitHandler: function(form){
            var url = $('.url').val();
            var formdata = new FormData(form);
            $.ajax({
                url: url,
                type: 'POST',
                data: formdata,
                processData: false,
                contentType: false,
                success: function(dataResult){
                    if(dataResult == '1'){
                        Toast.fire({
                            icon: 'success',
                            title: 'Updated Successfully.'
                        });
                        setTimeout(function(){ window.location.href = $('.rdt-url').val();}, 1000);
                    }
                },
                error: function(data){
                    if(data.status == 422){
                        $.each(data.responseJSON.errors, function(i, error){
                            var el = $(document).find('[name="' + i + '"]');
                            el.after($('<span class="error">' + error[0] + '</span>'));
                        });
                    }
                }
            });
        }
    });

    $(document).on("click", ".delete-room", function() {
        destroy_data($(this),'rooms/')
    });

    // ========================================
    // script for Tax module
    // ========================================

    $('#add_taxes').validate({
        rules: {
            title: {required: true},
            percentage: {required: true},
            tax_status: {required: true},
        },
        messages: {
            title: {required: "Please Enter Tax Title"},
            percentage: {required: "Please Enter Tax Percentage"},
            tax_status: {required: "Please Enter Tax Status"},
        },
        submitHandler: function(form){
            var url = $('.url').val();
            var formdata = new FormData(form);
            $.ajax({
                url: url,
                type: 'POST',
                data: formdata,
                processData: false,
                contentType: false,
                success: function(dataResult){
                    if(dataResult == '1'){
                        Toast.fire({
                            icon: 'success',
                            title: 'Added Successfully.'
                        });
                        setTimeout(function(){ window.location.href = url;}, 1000);
                    }
                },
                error: function(data){
                    if(data.status == 422){
                        $.each(data.responseJSON.errors, function(i, error){
                            var el = $(document).find('[name="' + i + '"]');
                            el.after($('<span class="error">' + error[0] + '</span>'));
                        });
                    }
                }
            });
        }
    });

    $('#update_taxes').validate({
        rules: {
            title: {required: true},
            percentage: {required: true},
            tax_status: {required: true},
        },
        messages: {
            title: {required: "Please Enter Tax Title"},
            percentage: {required: "Please Enter Tax Percentage"},
            tax_status: {required: "Please Enter Tax Status"},
        },
        submitHandler: function(form){
            var url = $('.url').val();
            var formdata = new FormData(form);
            $.ajax({
                url: url,
                type: 'POST',
                data: formdata,
                processData: false,
                contentType: false,
                success: function(dataResult){
                    if(dataResult == '1'){
                        Toast.fire({
                            icon: 'success',
                            title: 'Updated Successfully.'
                        });
                        setTimeout(function(){ window.location.href = $('.rdt-url').val();}, 1000);
                    }
                },
                error: function(data){
                    if(data.status == 422){
                        $.each(data.responseJSON.errors, function(i, error){
                            var el = $(document).find('[name="' + i + '"]');
                            el.after($('<span class="error">' + error[0] + '</span>'));
                        });
                    }
                }
            });
        }
    });

    $(document).on("click", ".delete-tax", function() {
        destroy_data($(this),'taxes/')
    });


    // ========================================
    // script for Contact Form
    // ========================================
    $('#message').validate({
        rules: {
            name: {required: true},
            email: {required: true},
            message: {required: true},
        },
        messages: {
            name: {required: "Please Enter Your Name"},
            email: {required: "Please Enter Your Email"},
            message: {required: "Please Enter Your Message"},
        },
        submitHandler: function(form){
            var url = $('.url').val();
            var formdata = new FormData(form);
            $.ajax({
                url: url,
                type: 'POST',
                data: formdata,
                processData: false,
                contentType: false,
                success: function(dataResult){
                    if(dataResult == '1'){
                        Toast.fire({
                            icon: 'success',
                            title: 'Message Sent Successfully.'
                        });
                        setTimeout(function(){ window.location.reload();}, 1000);
                    }
                },
                error: function(data){
                    if(data.status == 422){
                        $.each(data.responseJSON.errors, function(i, error){
                            var el = $(document).find('[name="' + i + '"]');
                            el.after($('<span class="error">' + error[0] + '</span>'));
                        });
                    }
                }
            });
        }
    });

    $(document).on("click", ".delete-contact", function() {
        destroy_data($(this),'contact/')
    });

    // ========================================
    // script for Banner Slider
    // ========================================
    $('#add_banner').validate({
        rules: {
            title: {required: true},
            subtitle: {required: true},
            status: {required: true},
            img:{required: true},
        },
        messages: {
            title: {required: "Please Enter Banner Title"},
            subtitle: {required: "Please Enter Banner Sub Title"},
            status: {required: "Please Enter Banner Status"},
            img: {required: "Please Enter Banner Image"},
        },
        submitHandler: function(form){
            var url = $('.url').val();
            var formdata = new FormData(form);
            $.ajax({
                url: url,
                type: 'POST',
                data: formdata,
                processData: false,
                contentType: false,
                success: function(dataResult){
                    if(dataResult == '1'){
                        Toast.fire({
                            icon: 'success',
                            title: 'Added Successfully.'
                        });
                        setTimeout(function(){ window.location= url;}, 1000);
                    }
                },
                error: function(data){
                    if(data.status == 422){
                        $.each(data.responseJSON.errors, function(i, error){
                            var el = $(document).find('[name="' + i + '"]');
                            el.after($('<span class="error">' + error[0] + '</span>'));
                        });
                    }
                }
            });
        }
    });

    $('#update_banner').validate({
        rules: {
            title: {required: true},
            subtitle: {required: true},
            status: {required: true},
        },
        messages: {
            title: {required: "Please Enter Banner Title"},
            subtitle: {required: "Please Enter Banner Sub Title"},
            status: {required: "Please Enter Banner Status"},
        },
        submitHandler: function(form){
            var url = $('.url').val();
            var formdata = new FormData(form);
            $.ajax({
                url: url,
                type: 'POST',
                data: formdata,
                processData: false,
                contentType: false,
                success: function(dataResult){
                    if(dataResult == '1'){
                        Toast.fire({
                            icon: 'success',
                            title: 'Updated Successfully.'
                        });
                        setTimeout(function(){ window.location.href = $('.rdt-url').val();}, 1000);
                    }
                },
                error: function(data){
                    if(data.status == 422){
                        $.each(data.responseJSON.errors, function(i, error){
                            var el = $(document).find('[name="' + i + '"]');
                            el.after($('<span class="error">' + error[0] + '</span>'));
                        });
                    }
                }
            });
        }
    });

    $(document).on("click", ".delete-banner", function() {
        destroy_data($(this),'banner/')
    });

    // ========================================
    // script for General Settings
    // ========================================
    $('#updateGeneralSetting').validate({
        rules: {
            site_name: {required: true},
            site_title: {required: true},
            phone: {required: true},
            email: {required: true},
            address: {required: true},
        },
        messages: {
            site_name: {required: "Please Enter Site Name"},
            site_title: {required: "Please Enter Site Title"},
            phone: {required: "Please Enter Site Number"},
            email: {required: "Please Enter Site Email"},
            address: {required: "Please Enter Site Address"},
        },
        submitHandler: function(form){
            var url = $('.url').val();
            var formdata = new FormData(form);
            $.ajax({
                url: url,
                type: 'POST',
                data: formdata,
                processData: false,
                contentType: false,
                success: function(dataResult){
                    console.log(dataResult);
                    setTimeout(function(){ window.location.href = url;}, 1000);
                    Toast.fire({
                        icon: 'success',
                        title: 'Updated Successfully.'
                    });
                        
                },
                error: function(data){
                    if(data.status == 422){
                        $.each(data.responseJSON.errors, function(i, error){
                            var el = $(document).find('[name="' + i + '"]');
                            el.after($('<span class="error">' + error[0] + '</span>'));
                        });
                    }
                }
            });
        }
    });

    // ========================================
    // script for Admin Module
    // ========================================
    $('#updateProfileSetting').validate({
        rules: {
            admin_name: {required: true}, 
            admin_email: {required: true},
            username: {required: true},
        },
        messages: {
            admin_name: {required: "Please Enter Admin Name"},
            admin_email: {required: "Please Enter Admin Email"},
            username: {required: "Please Enter Admin Username"},
        },
        submitHandler: function(form){
            var url = $('.url').val();
            var formdata = new FormData(form);
            $.ajax({
                url: url,
                type: 'POST',
                data: formdata,
                processData: false,
                contentType: false,
                success: function(dataResult){
                    setTimeout(function(){ window.location.href = url;}, 1000);
                    Toast.fire({
                        icon: 'success',
                        title: 'Updated Successfully.'
                    });
                        
                },
                error: function(data){
                    if(data.status == 422){
                        $.each(data.responseJSON.errors, function(i, error){
                            var el = $(document).find('[name="' + i + '"]');
                            el.after($('<span class="error">' + error[0] + '</span>'));
                        });
                    }
                }
            });
        }
    });

    $('#updateAdminPassword').validate({
        rules: {
            password: { required: true },
            new_pass: { required: true },
            re_pass: { required: true, equalTo: "#new-pass" },
        },
        messages: {
            password: { required: "Old Password is Required" },
            new_pass: { required: "New Password is Required" },
            re_pass: { required: "Please Re-enter Correct New Password" }
        },
        submitHandler: function (form) {
            var url = $('.p-url').val();
            var formdata = new FormData(form);
            $.ajax({
                url: url,
                type: 'POST',
                data: formdata,
                processData: false,
                contentType: false,
                dataType: 'json',
                success: function (dataResult) {
                    if (dataResult == '1') {
                        setTimeout(function () {
                            window.location.reload();
                        }, 1000);
                        Toast.fire({
                            icon: 'success',
                            title: 'Updated Succesfully.'
                        })
                    }else{
                        $.each(dataResult, function (i, error) {
                            var el = $(document).find('[name="' + i + '"]');
                            el.after($('<span class="error">' + error + '</span>'));
                        });
                    }
                },
                error: function (data) {
                    if (data.status == 422) {
                        $.each(data.responseJSON.errors, function (i, error) {
                            var el = $(document).find('[name="' + i + '"]');
                            el.after($('<span class="error">' + error[0] + '</span>'));
                        });
                    }
                }
            });
        }
    });
    
    // ========================================
    // script for Social Links
    // ========================================
    $('#update_social').validate({
        
        submitHandler: function(form){
            var url = $('.url').val();
            var formdata = new FormData(form);
            $.ajax({
                url: url,
                type: 'POST',
                data: formdata,
                processData: false,
                contentType: false,
                success: function(dataResult){
                    console.log(dataResult);
                    setTimeout(function(){ window.location.href = url;}, 1000);
                    Toast.fire({
                        icon: 'success',
                        title: 'Updated Successfully.'
                    });
                        
                },
                error: function(data){
                    if(data.status == 422){
                        $.each(data.responseJSON.errors, function(i, error){
                            var el = $(document).find('[name="' + i + '"]');
                            el.after($('<span class="error">' + error[0] + '</span>'));
                        });
                    }
                }
            });
        }
    });

    $('#update_sociallinks').validate({
        rules: {
            url: {required: true},
        },
        messages: {
            url: {required: "Please Enter Url"},
        },
        submitHandler: function(form){
            var url = $('.url').val();
            var id = $('input[name=social_id]').val();
            var formdata = new FormData(form);
            $.ajax({
                url: url+'/'+id,
                type: 'POST',
                data: formdata,
                processData: false,
                contentType: false,
                success: function(dataResult){
                    if(dataResult == '1'){
                        Toast.fire({
                            icon: 'success',
                            title: 'Updated Successfully.'
                        });
                        setTimeout(function(){ window.location.reload();}, 1000);
                    }
                },
                error: function(data){
                    if(data.status == 422){
                        $.each(data.responseJSON.errors, function(i, error){
                            var el = $(document).find('[name="' + i + '"]');
                            el.after($('<span class="error">' + error[0] + '</span>'));
                        });
                    }
                }
            });
        }
    });

    // ========================================
    // script for Hotel Rules Module
    // ========================================
    $('#add_rules').validate({
        rules: {
            title: {required: true},
        },
        messages: {
            title: {required: "Please Enter Title"},
        },
        submitHandler: function(form){
            var url = $('.url').val();
            var formdata = new FormData(form);
            $.ajax({
                url: url,
                type: 'POST',
                data: formdata,
                processData: false,
                contentType: false,
                success: function(dataResult){
                    if(dataResult == '1'){
                        Toast.fire({
                            icon: 'success',
                            title: 'Added Successfully.'
                        });
                        setTimeout(function(){ window.location= url;}, 1000);
                    }
                },
                error: function(data){
                    if(data.status == 422){
                        $.each(data.responseJSON.errors, function(i, error){
                            var el = $(document).find('[name="' + i + '"]');
                            el.after($('<span class="error">' + error[0] + '</span>'));
                        });
                    }
                }
            });
        }
    });

    $('#update_rules').validate({
        rules: {
            title: {required: true},
        },
        messages: {
            title: {required: "Please Enter Title"},
        },
        submitHandler: function(form){
            var url = $('.url').val();
            var formdata = new FormData(form);
            $.ajax({
                url: url,
                type: 'POST',
                data: formdata,
                processData: false,
                contentType: false,
                success: function(dataResult){
                    if(dataResult == '1'){
                        Toast.fire({
                            icon: 'success',
                            title: 'Updated Successfully.'
                        });
                        setTimeout(function(){ window.location.href = $('.rdt-url').val();}, 1000);
                    }
                },
                error: function(data){
                    if(data.status == 422){
                        $.each(data.responseJSON.errors, function(i, error){
                            var el = $(document).find('[name="' + i + '"]');
                            el.after($('<span class="error">' + error[0] + '</span>'));
                        });
                    }
                }
            });
        }
    });

    $(document).on("click", ".delete-rules", function() {
        destroy_data($(this),'hotel-rules/')
    });


    // ========================================
    // script for SignUp Form
    // ========================================
    $('#signup_form').validate({
        rules: {
            name: {required: true},
            email: {required: true},
            phone: {required: true},
            city: {required: true},
            state: {required: true},
            code: {required: true},
            country: {required: true},
            password: {required: true},
        },
        messages: {
            name: {required: "Please Enter Your Name"},
            email: {required: "Please Enter Your Email"},
            phone: {required: "Please Enter Your Phone"},
            city: {required: "Please Enter Your City"},
            state: {required: "Please Enter Your State"},
            code: {required: "Please Enter Your Pin Code"},
            country: {required: "Please Enter Your Country"},
            password: {required: "Please Enter Your Password"},
        },
        submitHandler: function(form){
            var url = $('.url').val();
            var login = $('.url-login').val();
            var formdata = new FormData(form);
            $.ajax({
                url: url,
                type: 'POST',
                data: formdata,
                processData: false,
                contentType: false,
                success: function(dataResult){
                    if(dataResult == '1'){
                        Toast.fire({
                            icon: 'success',
                            title: 'Signup Successfully.'
                        });
                        setTimeout(function(){ window.location.href = login;}, 1000);
                    }
                },
                error: function(data){
                    if(data.status == 422){
                        $.each(data.responseJSON.errors, function(i, error){
                            var el = $(document).find('[name="' + i + '"]');
                            el.after($('<span class="error">' + error[0] + '</span>'));
                        });
                    }
                }
            });
        }
    });

    // ========================================
    // script for User Login
    // ========================================
    $('#user_login').validate({
        rules: {
            useremail: {required: true},
            password: {required: true}
        },
        messages: {
            useremail: {required: "Email Address is required"},
            password: {required: "Password is required"},
        },
        submitHandler: function(form){
            var url = $('.url').val();
            var formdata = new FormData(form);
            $.ajax({
                url: url+'/user_login',
                type: 'POST',
                data: formdata,
                processData: false,
                contentType: false,
                success: function(dataResult){
                    console.log(dataResult);
                    if(dataResult == '1'){
                      Toast.fire({
                        icon: 'success',
                        title: 'Logged In Succesfully.'
                      })
                      setTimeout(function(){;
                        window.location.href=document.referrer;
                      }, 3000);
                    }else{
                        $.each(dataResult, function(i, error) {
                          var el = $(document).find('[name="' + i + '"]').css('border-color','red');
                              Toast.fire({
                                  icon: 'error',
                                  title: error
                          })
                        });
                    }
                }
            })
        }
    });

    // ========================================
    // script for User Logout
    // ========================================

    $('.user-logout').click(function(){
        var url = $('meta[name="site-url"]').attr('content');
        $.ajax({
            url: url+'/logout',
            type: 'GET',
            cache: false,
            success: function(dataResult){
                if(dataResult == '1'){
                    setTimeout(function(){
                        window.location.href = url+'/';
                    }, 500);
                    Toast.fire({
                        icon: 'success',
                        title: 'Logged Out Successfully.'
                    })
                }
            }
        });
    });

    // ========================================
    // script for Update Profile
    // ========================================
    $('#updateprofile').validate({
        rules: {
            name: {required: true},
            phone: {required: true},
            city: {required: true},
            state: {required: true},
            country: {required: true},
            code: {required: true},
        },
        messages: {
            name: {required: "Please Enter Name"},
            phone: {required: "Please Enter Phone"},
            city: {required: "Please Enter City"},
            state: {required: "Please Enter State"},
            Country: {required: "Please Enter Country"},
            Code: {required: "Please Enter Pin Code"},
        },
        submitHandler: function(form){
            var url = $('.url').val();
            var formdata = new FormData(form);
            $.ajax({
                url: url,
                type: 'POST',
                data: formdata,
                processData: false,
                contentType: false,
                success: function(dataResult){
                    if(dataResult == '1'){
                        Toast.fire({
                            icon: 'success',
                            title: 'Profile Updated Successfully.'
                        });
                        setTimeout(function(){ window.location.reload();}, 1000);
                    }
                },
                error: function(data){
                    if(data.status == 422){
                        $.each(data.responseJSON.errors, function(i, error){
                            var el = $(document).find('[name="' + i + '"]');
                            el.after($('<span class="error">' + error[0] + '</span>'));
                        });
                    }
                }
            });
        }
    });

    // ========================================
    // script for Update User Password
    // ========================================
    $('#changepassword').validate({
        rules: {
            password: { required: true },
            new_pass: { required: true },
            re_pass: { required: true, equalTo: "#new-pass" },
        },
        messages: {
            password: { required: "Old Password is Required" },
            new_pass: { required: "New Password is Required" },
            re_pass: { required: "Please Re-enter Correct New Password" }
        },
        submitHandler: function (form) {
            var url = $('.url').val();
            var formdata = new FormData(form);
            $.ajax({
                url: url,
                type: 'POST',
                data: formdata,
                processData: false,
                contentType: false,
                dataType: 'json',
                success: function (dataResult) {
                    if (dataResult == '1') {
                        setTimeout(function () {
                            window.location.reload();
                        }, 1000);
                        Toast.fire({
                            icon: 'success',
                            title: 'Updated Succesfully.'
                        })
                    }else{
                        $.each(dataResult, function (i, error) {
                            var el = $(document).find('[name="' + i + '"]');
                            el.after($('<span class="error">' + error + '</span>'));
                        });
                    }
                },
                error: function (data) {
                    if (data.status == 422) {
                        $.each(data.responseJSON.errors, function (i, error) {
                            var el = $(document).find('[name="' + i + '"]');
                            el.after($('<span class="error">' + error[0] + '</span>'));
                        });
                    }
                }
            });
        }
    });

});