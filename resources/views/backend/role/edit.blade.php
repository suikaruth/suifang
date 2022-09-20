@extends('backend.layouts.admin')
@section('content')
    <div class="box">
        <form action="{{ url('/followup/role/edit')}}" method="post" class="form_single">
            <div class="box-body">
                <div class="form-group clearfix">
                    <label class="col-sm-2"><span class="red_icon">*</span>角色名称</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="name" placeholder="角色名称"
                               value="@if(!empty($role)){{ $role->name }}@endif" data-rule="required">
                    </div>
                </div>
                <div class="form-group clearfix">
                    <label class="col-sm-2">描述</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="description" placeholder="描述"
                               value="@if(!empty($role)){{ $role->description }}@endif">
                    </div>
                </div>
                <div class="form-group clearfix">
                    <label class="col-xs-12 col-sm-3 col-md-2 control-label"><span class="red_icon">*</span>数据权限类型</label>
                    <div class="col-sm-6">
                        <select name="type"  id="type" class="form-control">
                            @foreach(\App\Http\Models\Role::$type as $key=>$type)
                                <option value="{{$key}}" @if($role['type'] == $key) selected @endif>{{$type}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="form-group clearfix">
                    <label class="col-sm-2"><span class="red_icon">*</span>权限</label>
                    <div class="col-sm-6">
                        <div>
                            <ul id="tree" class="ztree" style="width:560px; overflow:auto;"></ul>
                        </div>
                    </div>
                </div>
            </div>
            {!! csrf_field() !!}
            <input type="hidden" name="id" value="@if(!empty($role)){{ $role->id }}@endif">
            <input type="hidden" name="rules" id="rules" value="@if(!empty($role)){{ $role->rules }}@endif">
            <div class="box-footer">
                <button type="submit" class="btn ladda-button ajax-post" data-style="slide-up" target-form="form_single">
                    <span class="ladda-label">确 定</span>
                </button>
                <a class="btn" onclick="javascript:history.back(-1);return false;"> 返 回</a>
            </div>
        </form>
    </div>
    <link rel="stylesheet" href="/followup/ext/zTree/css/zTreeStyle/metro.css">
    <script src="/followup/ext/zTree/js/jquery.ztree.all-3.5.min.js"></script>
    <script type="text/javascript">
        function beforeSubmit() {
            var zTree = $.fn.zTree.getZTreeObj("tree");
            var checkedNodes = zTree.getCheckedNodes();
            var length = checkedNodes.length;
            var rules = '';
            for (var i in checkedNodes){
                if(length == (parseInt(i) +1)){
                    rules += checkedNodes[i]['id'];
                }else {
                    rules += checkedNodes[i]['id']+',';
                }
            }
            if(rules == ''){
                layer.msg("请选择权限",{icon:2});
                return false;
            }
            $("#rules").val(rules);
            return true;
        }

        var zTree;
        var demoIframe;
        function addHoverDom(treeId, treeNode) {
            var sObj = $("#" + treeNode.tId + "_span");
            if (treeNode.editNameFlag || $("#addBtn_"+treeNode.tId).length>0) return;
            var addStr = "<span class='button remove' id='removeBtn_" + treeNode.tId
                + "' title='add node' onfocus='this.blur();'></span>";

            addStr += "<span class='button add' id='addBtn_" + treeNode.tId + "'></span>";
            addStr += "<span class='button edit' id='editBtn_" + treeNode.tId + "'></span>";
            sObj.after(addStr);
            var btn = $("#addBtn_"+treeNode.tId);
            if (btn) btn.bind("click", function(){
                var zTree = $.fn.zTree.getZTreeObj("treeDemo");
                zTree.addNodes(treeNode, {id:(1000 + newCount), pId:treeNode.id, name:"new node" + (newCount++)});
                return false;
            });
        };

        function removeHoverDom(treeId, treeNode) {
            $("#addBtn_"+treeNode.tId).unbind().remove();
            $("#removeBtn_"+treeNode.tId).unbind().remove();
            $("#editBtn_"+treeNode.tId).unbind().remove();
        };

        var setting = {
            check: {
                enable: true
            },
            view: {
                //addHoverDom: addHoverDom,
                //removeHoverDom: removeHoverDom,
                dblClickExpand: false,
                showLine: true,
                selectedMulti: false
            },
            data: {
                simpleData: {
                    enable:true,
                    idKey: "id",
                    pIdKey: "pId",
                    rootPId: ""
                }
            },
            callback: {
                beforeClick: function(treeId, treeNode) {
                    return false;
                    var zTree = $.fn.zTree.getZTreeObj("tree");
                    if (treeNode.isParent) {
                        zTree.expandNode(treeNode);
                        return false;
                    } else {
                        demoIframe.attr("src",treeNode.target + ".html");
                        return true;
                    }
                }
            }
        };
        var zNodes = {!! $menus !!};
        $(document).ready(function(){
            var t = $("#tree");
            var tree = $.fn.zTree.init(t, setting, zNodes);
            tree.expandAll(false);
        });

    </script>
@endsection