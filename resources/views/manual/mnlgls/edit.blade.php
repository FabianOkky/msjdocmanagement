@extends('layouts.app', ['class' => 'g-sidenav-show bg-gray-100'])
{{-- section content --}}
@section('content')
    @include('layouts.navbars.auth.topnav', ['title' => ''])
    <div class="card shadow-lg mx-4">
        <div class="card-body p-3">
            <div class="row gx-4">
                <div class="col-lg">
                    <div class="nav-wrapper">
                        {{-- button back --}}
                        <button class="btn btn-secondary mb-0" onclick="history.back()"><i class="fas fa-circle-left me-1">
                            </i><span class="font-weight-bold">Kembali</button>
                        {{-- check authorize edi --}}
                        @if ($authorize->edit == '1')
                            {{-- button save --}}
                            <button class="btn btn-primary mb-0" id="{{ $dmenu }}-save"
                                onclick="event.preventDefault(); document.getElementById('{{ $dmenu }}-form').submit();"><i
                                    class="fas fa-floppy-disk me-1"> </i><span class="font-weight-bold">Simpan</button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <form role="form" method="POST" action="{{ URL::to($url_menu . '/' . $idencrypt) }}"
                        enctype="multipart/form-data" id="{{ $dmenu }}-form">
                        @csrf
                        @method('PUT')
                        <div class="card-body">
                            <p class="text-uppercase text-sm">Edit {{ $title_menu }}</p>
                            <hr class="horizontal dark mt-0">
                            <div class="row">
                                {{-- retrieve table header --}}
                                
                                @php
                                    use Carbon\Carbon;
                                    $currentdate = Carbon::now();
                                    $tanggalexpired = Carbon::parse($list->tanggal_expired);
                                    $temp = $tanggalexpired->copy()->subWeeks($list->reminder);
                                    $booldate = ($temp <= $currentdate) ? true : false;
                                    // $booldateremind = ($list->reminder != '' && $list->reminder != null) ? true : false;
                                @endphp
                                @foreach ($table_header as $header)
                                    @php
                                        $primary = false;
                                        $generateid = false;
                                        foreach ($table_primary as $p) {
                                            $primary == false
                                                ? ($p->field == $header->field
                                                    ? ($primary = true)
                                                    : ($primary = false))
                                                : '';
                                            $generateid == false
                                                ? ($p->generateid == $header->field
                                                    ? ($generateid = true)
                                                    : ($generateid = false))
                                                : '';
                                        }
                                        $header->class == 'readonly' ? ($primary = true) : '';
                                    @endphp
                                    
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            {{-- display label alias on type field not hidden --}}
                                            @if ($header->type != 'hidden' && $header->field != 'extend' && $header->field != 'status')
                                                <label for="example-text-input"
                                                class="form-control-label">{{ $header->alias }}</label>
                                            @endif

                                            @if ($booldate && $header->field == 'extend')
                                                <label for="example-text-input"
                                                class="form-control-label">{{ $header->alias }}</label>
                                            @endif
                                            {{-- field type char and string --}}
                                            @if (($header->type == 'char' || $header->type == 'string') && $header->field != 'status')
                                                @if ($primary)
                                                    <br>
                                                    <span for="example-text-input" style="margin: 10px;"
                                                        class="form-control-label">{{ $list->{$header->field} }}</span>
                                                @endif
                                                <input class="form-control {{ $header->class }}"
                                                    {{ $primary ? ' key=true type=hidden' : ' type=text' }}
                                                    value="{{ $list ? $list->{$header->field} : old($header->field) }}"
                                                    name="{{ $header->field }}" maxlength="{{ $header->length }}">
                                                @if ($header->note != '')
                                                    <p class='text-secondary text-xs pt-1 px-1'>
                                                        {{ '*) ' . $header->note }}
                                                    </p>
                                                @endif
                                                {{-- field type email --}}
                                            @elseif ($header->type == 'email')
                                                @if ($primary)
                                                    <br>
                                                    <span for="example-text-input" style="margin: 10px;"
                                                        class="form-control-label">{{ $list->{$header->field} }}</span>
                                                @endif
                                                <input class="form-control {{ $header->class }}"
                                                    {{ $primary ? ' key=true type=hidden' : ' type=email' }}
                                                    value="{{ $list ? $list->{$header->field} : old($header->field) }}"
                                                    name="{{ $header->field }}" maxlength="{{ $header->length }}">
                                                @if ($header->note != '')
                                                    <p class='text-secondary text-xs pt-1 px-1'>
                                                        {{ '*) ' . $header->note }}
                                                    </p>
                                                @endif
                                                {{-- field type text --}}
                                            @elseif ($header->type == 'text')
                                                <textarea class="form-control" name="{{ $header->field }}" maxlength="{{ $header->length }}">{{ $list ? $list->{$header->field} : old($header->field) }}</textarea>
                                                @if ($header->note != '')
                                                    <p class='text-secondary text-xs pt-1 px-1'>
                                                        {{ '*) ' . $header->note }}
                                                    </p>
                                                @endif
                                                {{-- field type number --}}
                                            @elseif ($header->type == 'number')
                                                @if ($header->field == 'reminder')
                                                    @if ($primary)
                                                        <br>
                                                        <span for="example-text-input" style="margin: 10px;"
                                                            class="form-control-label">{{ $list->{$header->field} }}</span>
                                                    @endif
                                                    <input class="form-control {{ $header->class }}"
                                                        {{ $primary ? ' key=true type=hidden' : ' type=number' }}
                                                        value="{{ $list ? $list->{$header->field} : old($header->field) }}"
                                                        name="{{ $header->field }}" max="{{ $header->length }}">

                                                        <input type="radio" name="duration" value="week" checked> Week
                                                        <input type="radio" name="duration" value="month" {{ old('duration') == 'month' ? 'checked' : '' }}> Month
                                                        <input type="radio" name="duration" value="year" {{ old('duration') == 'year' ? 'checked' : '' }}> Year
                                                    @if ($header->note != '')
                                                        <p class='text-secondary text-xs pt-1 px-1'>
                                                            {{ '*) ' . $header->note }}
                                                        </p>
                                                    @endif
                                                
                                                @elseif ($header->field == 'extend' && $booldate)
                                                    @if ($primary)
                                                        <br>
                                                        <span for="example-text-input" style="margin: 10px;"
                                                            class="form-control-label">{{ $list->{$header->field} }}</span>
                                                    @endif
                                                    <input class="form-control {{ $header->class }}"
                                                        {{ $primary ? ' key=true type=hidden' : ' type=number' }}
                                                        value="{{ $list ? $list->{$header->field} : old($header->field) }}"
                                                        name="{{ $header->field }}" max="{{ $header->length }}">

                                                        <input type="radio" name="extendtime" value="week" checked> Week
                                                        <input type="radio" name="extendtime" value="month" {{ old('extendtime') == 'month' ? 'checked' : '' }}> Month
                                                        <input type="radio" name="extendtime" value="year" {{ old('extendtime') == 'year' ? 'checked' : '' }}> Year
                                                    @if ($header->note != '')
                                                        <p class='text-secondary text-xs pt-1 px-1'>
                                                            {{ '*) ' . $header->note }}
                                                        </p>
                                                    @endif
                                                @elseif ($header->field != 'extend' && $header->field != 'reminder')
                                                    @if ($primary)
                                                        <br>
                                                        <span for="example-text-input" style="margin: 10px;"
                                                            class="form-control-label">{{ $list->{$header->field} }}</span>
                                                    @endif
                                                    <input class="form-control {{ $header->class }}"
                                                        {{ $primary ? ' key=true type=hidden' : ' type=number' }}
                                                        value="{{ $list ? $list->{$header->field} : old($header->field) }}"
                                                        name="{{ $header->field }}" max="{{ $header->length }}">
                                                    @if ($header->note != '')
                                                        <p class='text-secondary text-xs pt-1 px-1'>
                                                            {{ '*) ' . $header->note }}
                                                        </p>
                                                    @endif
                                                @endif
                                                {{-- field type currency --}}
                                            @elseif ($header->type == 'currency')
                                                @if ($primary)
                                                    <br>
                                                    <span for="example-text-input" style="margin: 10px;"
                                                        class="form-control-label">{{ $list->{$header->field} }}</span>
                                                @endif
                                                <input class="form-control {{ $header->class }}"
                                                    {{ $primary ? ' key=true type=hidden' : ' type=number' }}
                                                    value="{{ $list ? $list->{$header->field} : old($header->field) }}"
                                                    name="{{ $header->field }}" max="{{ $header->length }}">
                                                @if ($header->note != '')
                                                    <p class='text-secondary text-xs pt-1 px-1'>
                                                        {{ '*) ' . $header->note }}
                                                    </p>
                                                @endif
                                                {{-- field type password --}}
                                            @elseif ($header->type == 'password')
                                                <div class="flex flex-col mb-2 input-group pass">
                                                    <input class="form-control {{ $header->class }}"
                                                        {{ $primary ? ' key=true type=hidden' : ($header->filter == '1' ? ' type=password' : ' type=hidden') }}
                                                        value="{{ $list ? '' : $header->default }}"
                                                        name="{{ $header->field }}" max="{{ $header->length }}">
                                                    <span class="input-group-text" id="button-addon"
                                                        style="border-color:#d2d6da;"><i class="fas fa-eye showpass"
                                                            style="cursor: pointer;"></i></span>
                                                </div>
                                                <p class='text-primary text-xs pt-1'>Default Password :
                                                    <b>{{ $header->default }}</b>
                                                </p>
                                                {{-- field type file --}}
                                            @elseif ($header->type == 'file')
                                                <input class="form-control {{ $header->class }}" type="file"
                                                    id="{{ $header->field }}edit"
                                                    value="{{ $list ? $list->{$header->field} : old($header->field) }}"
                                                    name="{{ $header->field }}">
                                                <p class='text-info text-xs pt-1 px-1 mb-1'>
                                                    {{ $list ? $list->{$header->field} : old($header->field) }}
                                                </p>
                                                <p class='text-primary text-xs pt-3 mb-0'>Maksimal Size :
                                                    <b>{{ $header->length }} KB</b>
                                                </p>
                                                @if ($header->note != '')
                                                    <p class='text-primary text-xs pt-1'>
                                                        {{ $header->note }}
                                                    </p>
                                                @else
                                                    <p class='text-primary text-xs pt-1'>Format File :
                                                        <b>pdf,xls,xlsx</b>
                                                    </p>
                                                @endif
                                                {{-- field type date --}}
                                            @elseif ($header->type == 'date')
                                                @if ($primary)
                                                    <br>
                                                    <span for="example-text-input" style="margin: 10px;"
                                                        class="form-control-label">{{ $list->{$header->field} }}</span>
                                                @endif
                                                <input class="form-control {{ $header->class }}"
                                                    {{ $primary ? ' key=true type=hidden' : ' type=date' }}
                                                    value="{{ $list ? $list->{$header->field} : old($header->field) }}"
                                                    name="{{ $header->field }}" placeholder="dd-mm-yyyy"
                                                    onblur="this.type='text'; this.value = this.value.split('-').reverse().join('/');" 
                                                    onfocus="this.type='date';">
                            
                                                
                                                @if ($header->note != '')
                                                    <p class='text-secondary text-xs pt-1 px-1'>
                                                        {{ '*) ' . $header->note }}
                                                    </p>
                                                @endif
                                                {{-- field type hidden --}}
                                            @elseif ($header->type == 'hidden')
                                                <input class="form-control {{ $header->class }}" type="hidden"
                                                    value="{{ $header->default }}" name="{{ $header->field }}"
                                                    max="{{ $header->length }}">
                                                {{-- field type search --}}
                                            @elseif ($header->type == 'search')
                                                <div class="flex flex-col mb-2 input-group">
                                                    <input {{ $primary ? ' key=true type=hidden' : ' type=text' }}
                                                        name="{{ $header->field }}"
                                                        class="form-control {{ $header->class }}"
                                                        value="{{ $list ? $list->{$header->field} : old($header->field) }}">
                                                    <span class="input-group-text bg-primary text-light"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#searchModal{{ $header->field }}"
                                                        style="border-color:#d2d6da;border-left:3px solid #d2d6da;cursor: pointer;"><i
                                                            class="fas fa-search"></i></span>
                                                </div>
                                                <!-- Modal -->
                                                <div class="modal fade" id="searchModal{{ $header->field }}"
                                                    tabindex="-1" role="dialog" aria-labelledby="searchModalLabel"
                                                    aria-hidden="true">
                                                    <div class="modal-dialog modal-dialog-centered" role="document">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="searchModalLabel">
                                                                    List Data
                                                                </h5>
                                                                <button type="button" class="btn-close"
                                                                    data-bs-dismiss="modal" aria-label="Close">
                                                                    <span aria-hidden="true">&times;</span>
                                                                </button>
                                                            </div>
                                                            @if ($header->query != '')
                                                                @php
                                                                    $table_result = DB::select($header->query);
                                                                @endphp
                                                            @endif
                                                            <div class="modal-body">
                                                                <table class="table display"
                                                                    id="list_{{ $dmenu }}">
                                                                    @if ($table_result)
                                                                        <thead class="thead-light"
                                                                            style="background-color: #00b7bd4f;">
                                                                            <tr>
                                                                                <th width="20px">Action</th>
                                                                                @foreach ($table_result as $result)
                                                                                    @php
                                                                                        $sAsArray = array_keys(
                                                                                            (array) $result,
                                                                                        );
                                                                                    @endphp
                                                                                @endforeach
                                                                                @foreach ($sAsArray as $modal_h)
                                                                                    <th>{{ $modal_h }}</th>
                                                                                @endforeach
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            @foreach ($table_result as $modal_d)
                                                                                <tr>
                                                                                    @foreach ($table_result as $result)
                                                                                        @php
                                                                                            $field = array_keys(
                                                                                                (array) $result,
                                                                                            );
                                                                                        @endphp
                                                                                    @endforeach
                                                                                    <td width="20px"><span
                                                                                            class="btn badge bg-primary badge-lg"
                                                                                            onclick="select_modal('{{ $modal_d->{$field[0]} }}')"><i
                                                                                                class="bi bi-check-circle me-1"></i>
                                                                                            Select</span>
                                                                                    </td>
                                                                                    @foreach ($field as $header_field)
                                                                                        @php
                                                                                            $string = $header_field;
                                                                                        @endphp
                                                                                        <td
                                                                                            class="text-sm font-weight-normal">
                                                                                            {{ $modal_d->$string }}
                                                                                        </td>
                                                                                    @endforeach
                                                                                </tr>
                                                                            @endforeach
                                                                        </tbody>
                                                                    @endif
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                @if ($header->note != '')
                                                    <p class='text-secondary text-xs pt-1 px-1'>
                                                        {{ '*) ' . $header->note }}
                                                    </p>
                                                @endif
                                                <script>
                                                    function select_modal(id, name) {
                                                        $('input[name="{{ $header->field }}"]').val(id);
                                                        $('#searchModal{{ $header->field }}').modal('hide');
                                                    }
                                                </script>
                                                {{-- field type image --}}
                                            @elseif ($header->type == 'image')
                                                <div class="col-sm-auto">
                                                    <div class="position-relative">
                                                        <div>
                                                            <label for="file-input" style="left: -5px !important;"
                                                                id="{{ $header->field }}edit"
                                                                class="btn btn-xxl btn-icon-only bg-gradient-primary position-absolute bottom-0 mb-n2">
                                                                <i class="fa fa-pen top-0" data-bs-toggle="tooltip"
                                                                    data-bs-placement="top" title=""
                                                                    aria-hidden="true" data-bs-original-title="Edit Image"
                                                                    aria-label="Edit Image"></i>
                                                                <span class="sr-only">Edit Image</span>
                                                            </label>
                                                            <span
                                                                class="h-12 w-12 rounded-full overflow-hidden bg-gray-100">
                                                                <img src="{{ asset('/storage' . '/' . $list->{$header->field}) }}"
                                                                    id="{{ $header->field }}preview" alt="image"
                                                                    data-bs-toggle="modal" data-bs-target="#imageModal"
                                                                    class="w-30 border-radius-lg shadow-sm">
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <input class="form-control {{ $header->class }}" type="file"
                                                    value="{{ $list ? $list->{$header->field} : old($header->field) }}"
                                                    id="{{ $header->field }}" name="{{ $header->field }}"
                                                    style="display: none;">
                                                <p class='text-primary text-xs pt-3 mb-0'>Maksimal Size :
                                                    <b>{{ $header->length }} KB</b>
                                                </p>
                                                @if ($header->note != '')
                                                    <p class='text-primary text-xs pt-1'>
                                                        {{ $header->note }}
                                                    </p>
                                                @else
                                                    <p class='text-primary text-xs pt-1'>Format Image :
                                                        <b>PNG,JPG,JPEG</b>
                                                    </p>
                                                @endif
                                                <!-- Modal -->
                                                <div class="modal fade" id="imageModal" tabindex="-1" role="dialog"
                                                    aria-labelledby="imageModalLabel" aria-hidden="true">
                                                    <div class="modal-dialog modal-dialog-centered" role="document">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="imageModalLabel">Preview Image
                                                                </h5>
                                                                <button type="button" class="btn-close"
                                                                    data-bs-dismiss="modal" aria-label="Close">
                                                                    <span aria-hidden="true">&times;</span>
                                                                </button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <img src="{{ asset('/storage' . '/' . $list->{$header->field}) }}"
                                                                    alt="image"
                                                                    class="w-100 border-radius-lg shadow-sm">
                                                            </div>
                                                            <div class="modal-footer">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                                <script>
                                                    {{ $header->field }}.onchange = evt => {
                                                        const [file] = {{ $header->field }}.files
                                                        if (file) {
                                                            {{ $header->field . 'preview' }}.src = URL.createObjectURL(file)
                                                        }
                                                    }
                                                    $('#{{ $header->field }}edit').click(function() {
                                                        $('input[name="{{ $header->field }}"]').click();

                                                    });
                                                </script>
                                                {{-- field type enum --}}
                                            @elseif ($header->type == 'enum')
                                                @if ($primary)
                                                    <br>
                                                    <span for="example-text-input" style="margin: 10px;"
                                                        class="form-control-label">{{ $list->{$header->field} }}</span>
                                                @elseif ($generateid)
                                                    <br>
                                                    <span for="example-text-input" style="margin: 10px;"
                                                        class="form-control-label">{{ $list->{$header->field} }}</span>
                                                @endif
                                                
                                                <select class="form-select {{ $header->class }}"
                                                    name="{{ $header->field }}"
                                                    {{ $primary ? ' key=true style=display:none' : ($generateid ? ' style=display:none' : '') }}>
                                                    <option value="{{ $list->id_kategori }}">{{ $list->nama }}</option>
                                                    @if ($header->query != '')
                                                        @php
                                                            $data_query = DB::select($header->query);
                                                        @endphp
                                                        @foreach ($data_query as $q)
                                                            <?php $sAsArray = array_values((array) $q); ?>
                                                            <option value="{{ $sAsArray[0] }}"
                                                                {{ $sAsArray[0] == old($header->field) ? 'selected' : '' }}>
                                                                {{ $sAsArray[1] }}
                                                            </option>
                                                        @endforeach
                                                    @else
                                                        @php
                                                            $data_query = DB::table('mst_kategori')->where('isactive', '1')->get();
                                                        @endphp
                                                        @foreach ($data_query as $q)
                                                            <?php $sAsArray = array_values((array) $q); ?>
                                                            <option value="{{ $sAsArray[0] }}"
                                                                where="{{ $header->sub != '' ? $sAsArray[2] : '' }}"
                                                                {{ $sAsArray[0] == old($header->field) ? 'selected' : '' }}>
                                                                {{ $sAsArray[0] }} - {{ $sAsArray[1] }}
                                                            </option>
                                                        @endforeach
                                                    @endif
                                                </select>
                                                @if ($header->note != '')
                                                    <p class='text-secondary text-xs pt-1 px-1'>
                                                        {{ '*) ' . $header->note }}
                                                    </p>
                                                @endif
                                                <script>
                                                    $(this).val('{{ $list->{$header->field} }}')
                                                </script>
                                            @endif
                                            @error($header->field)
                                                <p class='text-danger text-xs pt-1'> {{ $message }} </p>
                                            @enderror
                                        </div>
                                    </div>
                                @endforeach
                                @if ($files && count($files) > 0)
                                    <div class="mb-3">
                                        <label class="form-label">Existing Files:</label>
                                        <div class="row">
                                            @foreach ($files as $item)
                                                <div class="col-md-4 mb-3">
                                                    <div class="card">
                                                        <div class="card-body text-center">
                                                            @if (pathinfo($item->file, PATHINFO_EXTENSION) == 'pdf')
                                                                <i class="fas fa-file-pdf fa-3x text-danger"></i>
                                                            @else
                                                                <i class="fas fa-file fa-3x text-secondary"></i>
                                                            @endif
                                                            <p class="mt-2 mb-1">
                                                                {{ strlen($item->file) > 30 ? substr(str_replace('softcopy-legalitas/', '', $item->file), 0, 30) . '...' : str_replace('softcopy-legalitas/', '', $item->file) }}
                                                            </p>
                                                            <a href="{{ asset('storage/softcopy-legalitas/' . $item->file) }}" target="_blank" class="btn btn-sm btn-primary mb-1">
                                                                View
                                                            </a>
                                                            <a href="{{ asset('storage/softcopy-legalitas/' . $item->file) }}" download="{{ pathinfo($item->file, PATHINFO_FILENAME) . '.' . pathinfo($item->file, PATHINFO_EXTENSION) }}" class="btn btn-sm btn-success mb-1">
                                                                Download
                                                            </a>
                                                            <button class="btn btn-sm btn-danger delete-file" data-id="{{ $item->id }}" onclick="deleteFile('{{ $item->id }}'); event.preventDefault();">
                                                                Delete
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                                
                                <input class="form-control" type="file" name="files[]" multiple data-allow-reorder="true" value="">
                                    <p class='text-primary text-xs pt-3 mb-0'>
                                        {{-- Maksimal Size : <b>{{ $header->length }} KB</b> --}}
                                    </p>
                                    <p class='text-primary text-xs pt-1'>Format File :
                                        <b>pdf, xls, xlsx</b>
                                    </p>
                                    <p class='text-secondary text-xs pt-1'>Note: You do not need to re-upload existing files.</p>

                            </div>
                            <hr class="horizontal dark">
                        </div>
                        <div class="card-footer align-items-center pt-0 pb-2">
                            {{-- @dd($currentdate, $tanggalexpired, $list) --}}
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    {{-- check flag js on dmenu --}}
    @if ($jsmenu == '1')
        @if (view()->exists("js.{$dmenu}"))
            @push('addjs')
                {{-- file js in folder (resources/views/js) --}}
                @include('js.' . $dmenu);
            @endpush
        @else
            @push('addjs')
                <script>
                    Swal.fire({
                        title: 'JS Not Found!!',
                        text: 'Please Create File JS',
                        icon: 'error',
                        confirmButtonColor: '#028284'
                    });
                </script>
            @endpush
        @endif
    @endif
    <script src="{{ asset('/') }}assets/js/filepond.js"></script>
    <script>
        // const filepond = FilePond.create(document.querySelector('input[name="files[]"]'));

        // console.log('Filepond:', filepond);
        // // Assuming you passed the list of files to the Blade view as `$tempfiles`
        // (json tempfile)
        // console.log(uploadedFiles);
        // uploadedFiles.forEach(file => {
        //     // Ensure file.folder and file.file are strings, and construct the URL properly
        //     const fileUrl = `{{ URL::to('/') }}/mnlgls/tmp-legalitas-load/${file.folder}/${file.file}`;
        //     console.log('File URL 1:', fileUrl);

        //     // Add each file to FilePond
        //     filepond.addFile({
        //         source: fileUrl, // Correctly format the file URL
        //         options: {
        //             type: 'local',
        //             file: {
        //                 name: file.file, // The name of the file
        //             },
        //             metadata: {
        //                 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') // Add CSRF token
        //             }
        //         }
        //     }).catch(error => {
        //         console.error('Error adding file:', error);
        //     });
        // });

        FilePond.setOptions({
            server: {
                process: {
                    url: '{{ URL::to('/') }}/mnlgls/tmp-legalitas-upload',
                    onload: (response) => {
                        console.log('Upload response:', response);
                        return response;
                    },
                    onerror: (error) => {
                        console.error('Upload error:', error);
                        alert('File upload failed.');
                    }
                },
                revert: {
                    url: '{{ URL::to('/') }}/mnlgls/tmp-legalitas-delete',
                    onload: (response) => {
                        console.log('Delete response:', response);
                        alert('File successfully deleted.');
                    },
                    onerror: (error) => {
                        console.error('Delete error:', error);
                        alert('File deletion failed.');
                    }
                },
                // load: (source, load, error, progress, abort, headers) => {
                //     try {
                //         const parsedSource = JSON.parse(source);
                //         const fileUrl = `{{ url('/mnlgls/tmp-legalitas-load') }}/${parsedSource.folder}/${parsedSource.file}`;
                //         console.log('apaini: ', fileUrl);
                //         fetch(fileUrl)
                //             .then(res => {
                //                 if (res.ok) {
                //                     return res.blob();
                //                 } else {
                //                     throw new Error('Failed to load file');
                //                 }
                //             })
                //             .then(blob => {
                //                 const file = new File([blob], parsedSource.file, { type: blob.type });
                //                 load(file);
                //             })
                //             .catch(err => {
                //                 console.error('Error loading file:', err);
                //                 error(err);
                //             });
                //     } catch (err) {
                //         console.error('Error parsing source:', err);
                //         error(err);
                //     }
                // },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            },
        });
    
    </script>
    
@endsection
@push('js')
    <script>
        $(document).ready(function() {});

        function deleteFile(id) {

        $.ajax({
            url: "{{ url($url_menu) . '/deleteFile' }}",
            type: "GET",
            dataType: "JSON",
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: {
                id: id,
            },
            success: function(message) {
                Swal.fire({
                    title: 'Message',
                    text: message,
                    icon: 'warning',
                    confirmButtonColor: '#3085d6'
                }).then(() => {
                    location.reload();
                });
            },
            error: function(jqXHR, textStatus, errorThrown) {
                console.log(jqXHR, textStatus, errorThrown);
                Swal.fire({
                    title: 'Sorry!',
                    text: 'Error Get data!',
                    icon: 'error',
                    confirmButtonColor: '#3085d6'
                });
            }
        })
        }
    </script>
@endpush
