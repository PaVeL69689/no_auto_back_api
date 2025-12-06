@extends('admin.layouts.default')


@section('content')


    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header border-0 bg-none">
            <div class="row">
                <div class="col-12 col-md">
                    <p class="fs15">DataTable</p>
                </div>
                <div class="col-auto align-self-center">
                    <button class="btn btn-sm btn-outline-template ml-2">
                        <i class="material-icons md-18">cloud_download</i> Export
                    </button>
                </div>
            </div>
        </div>
        <div class="card-body ">
            <div id="DataTables_Table_0_wrapper" class="dataTables_wrapper dt-bootstrap4 no-footer"><div class="row"><div class="col-sm-12 col-md-6"></div><div class="col-sm-12 col-md-6"></div></div><div class="row"><div class="col-sm-12"><table class="table datatable display responsive w-100 dataTable no-footer dtr-inline" id="DataTables_Table_0" role="grid" aria-describedby="DataTables_Table_0_info" style="width: 1004px;">
                <thead>
                    <tr role="row">
                        <th class="all sorting_asc" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" style="width: 87px;" aria-sort="ascending" aria-label="Order ID: activate to sort column descending"><a href="{{ url('/sort-id') }}">Order ID</a></th>
                        <th class="min-tablet sorting" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" style="width: 229px;" aria-label="Order From: activate to sort column ascending">Order From</th>
                        <th class="min-desktop sorting" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" style="width: 102px;" aria-label="Date: activate to sort column ascending">Date</th>
                        <th class="sorting" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" style="width: 104px;" aria-label="Status: activate to sort column ascending">Status</th>
                        <th class="min-desktop sorting" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" style="width: 266px;" aria-label="Order Receiver : activate to sort column ascending">Order Receiver </th>
                        <th class="sorting_disabled" rowspan="1" colspan="1" style="width: 70px;" aria-label=""></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cards as $card)
                        <tr role="row" class="odd">
                            <td tabindex="0" class="sorting_1">{{ $card->id }}</td>
                            <td>

                                @if($card->first_image)
                                    <div class="media">
                                        <figure class="mb-0 avatar avatar-40 mr-2">
                                            <img src="{{ asset($card->first_image->image) }}" alt="">
                                        </figure>
                                        <div class="media-body">
                                            <p class="mb-0 template-inverse">{{ $card->mark->name }}</p>
                                            <p class="text-template-primary-light">{{ $card->mark->name." ".$card->model->model}}</p>
                                        </div>

                                    </div>
                                @endif
                            </td>
                            <td> <!--Дата создания объявления в формате--> 27 октября 2025 21:42</td>
                            <td>
                                <div class="btn-danger btn btn-sm">на модерации</div>
                                <!-- на модерации, опубликовано, закрыто, заблокировано -->
                            </td>
                            <td>

                                @if($card->first_image)
                                    <div class="media">
                                        <figure class="mb-0 avatar avatar-40 mr-2">
                                            <!-- Аватарка пользователя или дефолтная картинка -->
                                            <img src="{{ asset($card->first_image->image) }}" alt="">
                                        </figure>
                                        <div class="media-body">
                                            <p class="mb-0 template-inverse">{{ $card->user->name }}</p>
                                            <p class="text-template-primary-light">Роль</p>
                                        </div>

                                    </div>
                                @endif    
                            </td>
                            <td>
                                <div class="dropdown">
                                    <button class="btn dropdown-toggle btn-sm btn-link" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="material-icons">more_horiz</i>
                                    </button>
                                    <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right">
                                        <a class="dropdown-item" href="#">View</a>
                                        <a class="dropdown-item" href="#">Edit</a>
                                        <a class="dropdown-item" href="{{ route('deleteApplications', ['id'=> $card->id]) }}">Delete</a>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-12 col-md-5">
            {{$cards->links()}}
            </div>
        </div>
        <div class="col-sm-12 col-md-7">
            <div class="dataTables_paginate paging_simple_numbers" id="DataTables_Table_0_paginate">
                <ul class="pagination">
                    <li class="paginate_button page-item previous disabled" id="DataTables_Table_0_previous">
                        <a href="#" aria-controls="DataTables_Table_0" data-dt-idx="0" tabindex="0" class="page-link">Previous</a></li><li class="paginate_button page-item active">
                            <a href="#" aria-controls="DataTables_Table_0" data-dt-idx="1" tabindex="0" class="page-link">1</a></li><li class="paginate_button page-item "><a href="#" aria-controls="DataTables_Table_0" data-dt-idx="2" tabindex="0" class="page-link">2</a></li><li class="paginate_button page-item next" id="DataTables_Table_0_next"><a href="#" aria-controls="DataTables_Table_0" data-dt-idx="3" tabindex="0" class="page-link">Next</a></li></ul></div></div></div></div>
        </div>
    </div>

@endsection