@extends('backend.layouts.admin')
@section('css')
@endsection
@section('js')
@endsection
@section('content')
    <form action="{{ URL('/followup/menu/edit') }}" method="post" class="form_single">
        <div class="box">
            <div class="box-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>名称</label>
                            <span>（系统后台显示菜单名称）</span>
                            <input class="form-control" name="name" placeholder="请输入菜单名称" value="{{ $info['name'] }}" type="text">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>排序值</label>
                            <span>（用户菜单的排序，默认为 0）</span>
                            <input class="form-control" name="sort" placeholder="请输入菜单排序值" value="{{ $info['sort'] }}" type="text">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>链接</label>
                            <span>（url函数解析的URL或者外链）</span>
                            <input class="form-control" name="url" placeholder="请输入菜单链接" value="{{ $info['url'] }}" type="text">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>上级菜单</label>
                            <span>（所属的上级菜单）</span>
                            <select name="pid" class="form-control">
                                <option value="0">顶级菜单</option>
                                @foreach($menu_select as $menu)
                                <option value="{{ $menu['id']  }}">{{ $menu['name']  }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>是否隐藏</label>
                            <span>（若隐藏则在菜单中不显示）</span>
                            <div>
                                <label class="margin-r-5"><input type="radio" name="is_hide" value="1" checked> 是</label>
                                <label><input type="radio" name="is_hide"  value="0"> 否</label>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>图标</label>
                            <span>（菜单小图标，为空则显示系统默认图标）</span>
                            <input class="form-control" name="icon" placeholder="请输入icon" value="{{ $info['icon'] }}" type="text">
                        </div>
                    </div>
                </div>
            </div>
            <div class="box-footer">
                <input type="hidden" name="id" value="{{$info['id']}}"/>
                <input type="hidden" name="_token" value="<?php echo csrf_token(); ?>">
                <button  type="submit" class="btn ladda-button ajax-post" data-style="slide-up" target-form="form_single">
                    <span class="ladda-label">确 定</span>
                </button>

                <a class="btn" onclick="javascript:history.back(-1);return false;"> 返 回</a>
            </div>
        </div>
    </form>

    <script type="text/javascript">
        admin.setValue("is_hide", '{{ $info['is_hide'] }}');
        admin.setValue("pid", '{{ $info['pid'] }}');
    </script>
@endsection