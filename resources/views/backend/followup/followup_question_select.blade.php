@extends('backend.layouts.adminNoHead')
@section('css')
<style>
    .btn {
        display: inline-block;
        margin-bottom: 0;
        font-weight: 400;
        text-align: center;
        white-space: nowrap;
        vertical-align: middle;
        touch-action: manipulation;
        cursor: pointer;
        border-radius: 3px;
        box-shadow: none;
        border: 1px solid transparent;
        background: #8977f6;
        color: #fff;
    }
</style>
@endsection
@section('js')
@endsection
@section('content')
    <div class="box">
        <div class="box-header">
            <div class="searchbar">
                <form method="get" >
                    <i class="fa fa-search fa-lg"></i>
                    <div class="input-group">
                        <span class="input-group-addon">题目</span>
                        <input class="form-control" name="question" value="{{$get['question']}}">
                    </div>
                    <div class="input-group">
                        <span class="input-group-addon">诊断</span>
                        <select name="disease_id" id="disease_id" class="form-control">
                            <option value="">请选择诊断</option>
                            @foreach($disease_list as $key => $type)
                                <option value="{{$key}}" @if($get['disease_id'] == $key) selected @endif>{{$type['dict_name']}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="input-group">
                        <span class="input-group-addon">题型分类</span>
                        <select name="type" id="type" class="form-control">
                            <option value="">请选择题型</option>
                            @foreach($type_array as $key => $type)
                                <option value="{{$key}}" @if($get['type'] == $key) selected @endif>{{$type}}</option>
                            @endforeach
                        </select>
                    </div>
                    <input class="form-control" name="question_ids" value="{{$get['question_ids']}}" style="display: none">
                    <input class="form-control hidden" name="hospital_id" value="{{$get['hospital_id']}}">
                    <input class="form-control hidden" name="department_id" value="{{$get['department_id']}}">
                    <input type="submit" class="btn" value="搜索" />
                </form>
            </div>
            <script type="text/javascript">
                $("#disease_id").select2();
                $("#type").select2();
            </script>
        </div>
        <!-- /.box-header -->
        <div class="box-body">
            <table  class="table table-bordered table-hover">
                <thead>
                <tr>
                    <th><input type="checkbox" class="selectAll" data-select="0"/></th>
                    <th>题目</th>
                    <th>诊断</th>
                    <th>题型分类</th>
                    <th>操作</th>
                </tr>
                </thead>
                @if (count($list) > 0)
                    <tbody>
                    @foreach($list as $vo)
                        <tr>
                            <td><input type="checkbox" name="ids" value="{{$vo['id']}}" /></td>
                            <th>{{$vo['question']}}</th>
                            <th>{{$vo['disease']}}</th>
                            <th>{{$type_array[$vo['type']]}}</th>
                            <th>
                                <a class="btn detail" data-id="{{$vo['id']}}"> 查 看</a>
                            </th>
                        </tr>
                    @endforeach
                    </tbody>
                @else
                    <tbody><tr class="odd"><td colspan="6" class="text-center" valign="top">无数据</td></tr></tbody>
                @endif
            </table>
        </div>
        <!-- /.box-body -->

        <div class="box-footer clearfix text-center">
            {!! $list->render() !!}
        </div>

    </div>
    <script>

        $('.detail').click(function () {
            var id = $(this).attr('data-id');
            parent.layer.open({
                type: 2,
                title: '查看内容',
                shadeClose: false,
                shade: 0.3,
                area: ['40%', '40%'],
                btn:['关闭'],
                content: '/followup/question/detail?id='+id,
            })
        });

        function getIds() {
            var ids= new Array();
            var i=0;
            $("input:checkbox[name='ids']:checked").each(function() { // 遍历name=test的多选框
                ids[i++]=$(this).val();  // 每一个被选中项的值
            });
            var list = [];
            var temp = document.createElement("div");
            @foreach($list as $key => $vo)
                if (ids.indexOf('{{$vo['id']}}') != -1){
                    temp.innerHTML = '{{$vo}}';
                    var output = temp.innerText || temp.textContent;
                    list['{{$key}}'] =  output;
                }
            @endforeach
            temp = null;
            return list;

        }
    </script>
@endsection