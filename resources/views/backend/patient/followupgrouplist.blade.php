<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>随访系统</title>
    <link rel="stylesheet" href="{{ URL::asset('/followup/ext/adminlte/bootstrap/css/bootstrap.min.css') }}">
    <script src="{{ URL::asset('/followup/ext/adminlte/plugins/jQuery/jquery-2.2.3.min.js') }}"></script>
    <script src="{{ URL::asset('/followup/ext/adminlte/bootstrap/js/bootstrap.min.js') }}"></script>
    <script src="{{ URL::asset('/followup/ext/layer/layer/layer.js') }}"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ URL::asset('/followup/ext/font-awesome/css/font-awesome.min.css') }}">
    <!-- Ionicons -->
    <link rel="stylesheet" href="{{ URL::asset('/followup/ext/ionicons/css/ionicons.min.css') }}">
</head>
<div class="main">
    <table class="table table-bordered table-hover">
        <form method="get">
            <input type="hidden" name="patient_id" value="{{$get['patient_id']}}" >
        <tr>
            <td>
                <input type="text" name="name" class="form-control" value="{{$get['name']}}" placeholder="随访组名称">
            </td>
            <!--<td>
                <select name="department_id" id="department_id" class="form-control" >
                    <option value="">请选择科室</option>
                    @foreach($deps as $dep)
                        <option value="{{$dep['depart_id']}}" @if($get['department_id'] == $dep['depart_id']) selected @endif>{{$dep['name']}}</option>
                    @endforeach
                </select>
            </td>-->
            <td colspan="2"><input type="submit" class="btn-sm btn-primary" value="搜索" /> </td>
        </tr>
        </form>
        <tr>
            <th width="20%">随访组名称</th>
            <!--<th width="20%">科室</th>-->
            <th width="20%">组员</th>
            <th width="40%">操作</th>
        </tr>
        @if (count($list) > 0 )
            @foreach($list as $item)
                <tr>
                    <td>{{ $item->name }}</td>
                    <!--<td>{{ $item->department->name }}</td>-->
                    <td>{{ $item->patients }}</td>
                    <td>
                        <a href="javascript:void(0);" data-id="{{$item->id}}" @if($item->is_add == 1) style="display: none;"  @endif onclick="addfollowupgroup('{{$get['patient_id']}}','{{$item->id}}','{{$item->name}}')" class="btn-sm btn-primary w50 add add-{{ $item->id }}">
                            <i class="fa fa-plus-square"></i>
                        </a>

                        <a href="javascript:void(0);" data-id="{{$item->id}}" @if($item->is_add == 0) style="display: none;"   @endif onclick="deletefollowupgroup('{{$get['patient_id']}}','{{$item->id}}','{{$item->name}}')" class="btn-sm btn-primary w50 delete delete-{{ $item->id }}">
                            <i class="fa fa-trash-o"></i>
                        </a>
                    </td>
                </tr>
            @endforeach
                @if($list->hasPages() > 0)
                <tr>
                    <td colspan="4" align="center"> {!! $list->render() !!}</td>
                </tr>
                @endif
        @else
            <tr class="odd">
                <td colspan="4" class="text-center" valign="top">无数据</td>
            </tr>
        @endif
    </table>
    <script type="text/javascript">
        $(document).ready(function () {
            //数据初始化
            init();
        });
        /**
         * 增加用户
         */
        function addfollowupgroup(patient_id,group_id,group_name) {
            $(".add-"+group_id).hide();
            $(".delete-"+group_id).show();
            parent.addmember(patient_id,group_id,group_name);
        }
        /**
         * 删除用户
         */
        function deletefollowupgroup(patient_id,group_id,group_name) {
            $(".add-"+group_id).show();
            $(".delete-"+group_id).hide();
            parent.deletemember(patient_id,group_id,false);
        }
        /**
         * 数据初始化
         */
        function init() {
            var add_ids = [];
            $(window.parent.document).find("input[name^=group_ids]").each(function () {
                add_ids.push($(this).val());
            });

            $(".add").each(function () {
                var id = $(this).data('id');

                if (in_array( id, add_ids )){
                    $(".add-"+id).hide();
                    $(".delete-"+id).show();
                }else{
                    $(".add-"+id).show();
                    $(".delete-"+id).hide();
                }
            })
        }

        function in_array(search,array){
            for(var i in array){
                if(array[i]==search){
                    return true;
                }
            }
            return false;
        }

    </script>
</div>
</body>
</html>