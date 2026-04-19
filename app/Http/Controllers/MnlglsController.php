<?php

namespace App\Http\Controllers;

use App\Helpers\Format_Helper;
use App\Helpers\Function_Helper;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;
use App\Models\ListModel;
use App\Models\TemporaryFiles;
use GuzzleHttp\Psr7\Request as Psr7Request;
use Illuminate\Support\Facades\Storage;
use Psy\Readline\Hoa\Console;

class MnlglsController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    // public function __construct()
    // {
    //     $this->middleware('auth');
    // }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\View\View
     */
    public function index($data)
    {
        // function helper
        $data['format'] = new Format_Helper;
        //list data table
        $data['table_header'] = DB::table('sys_table')->where(['gmenu' => $data['gmenuid'], 'dmenu' => $data['dmenu'], 'list' => '1'])->orderBy('urut')->get();
        $data['table_primary'] = DB::table('sys_table')->where(['gmenu' => $data['gmenuid'], 'dmenu' => $data['dmenu'], 'primary' => '1'])->orderBy('urut')->get();
        //check athorization access rules
        if ($data['authorize']->rules == '1') {
            $list = DB::table($data['tabel'])
                ->join('mst_kategori', 'mn_legalitas.id_kategori', '=', 'mst_kategori.id')
                ->where('rules', session('user')->idroles)
                ->select('mn_legalitas.*', 'mst_kategori.nama')
                ->get();

            $data['table_detail'] = $list;
        } else {
            $categories = DB::table('mst_kategori')->get();

            $list = DB::table($data['tabel'])
                ->join('mst_kategori', 'mn_legalitas.id_kategori', '=', 'mst_kategori.id')
                ->select('mn_legalitas.*', 'mst_kategori.nama')
                ->orderBy('mn_legalitas.id', 'DESC');

            if (request()->dateType) {
                if (request()->dateType == 1) {
                    $list = $list->whereBetween('tanggal_terbit', [request()->minDate, request()->maxDate]);
                } elseif (request()->dateType == 2) {
                    $list = $list->whereBetween('tanggal_mulai', [request()->minDate, request()->maxDate]);
                } elseif (request()->dateType == 3) {
                    $list = $list->whereBetween('tanggal_expired', [request()->minDate, request()->maxDate]);
                }
            }

            if (request()->category) {
                $list = $list->where('id_kategori', request()->category);
            }

            $list = $list->get();

            $data['table_detail'] = $list;
            $data['categories'] = $categories;
        }

        $data['file'] = DB::table('mn_softcopy_legalitas')
            ->whereIn('id_legalitas', $data['table_detail']->pluck('id'))
            ->get();

        // check data table primary
        if ($data['table_primary']) {
            // return page menu
            return view($data['url'], $data);
        } else {
            //if not exist
            $data['url_menu'] = 'error';
            $data['title_group'] = 'Error';
            $data['title_menu'] = 'Error';
            $data['errorpages'] = 'Not Found!';
            //return error page
            return view("pages.errorpages", $data);
        }
    }
    /**
     * Display the specified resource.
     */
    public function add($data)
    {
        // function helper
        $syslog = new Function_Helper;
        //list data table
        $data['table_primary'] = DB::table('sys_table')->where(['gmenu' => $data['gmenuid'], 'dmenu' => $data['dmenu'], 'primary' => '1'])->orderBy('urut')->get();
        $data['table_header'] = DB::table('sys_table')->where(['gmenu' => $data['gmenuid'], 'dmenu' => $data['dmenu'], 'show' => '1'])->orderBy('urut')->get();

        $data['mnopgs'] = request();

        // dd($data['table_header']);

        //check athorization access add
        if ($data['authorize']->add == '1') {
            // return page menu
            return view($data['url'], $data);
        } else {
            //if not athorize
            $data['url_menu'] = $data['url_menu'];
            $data['title_group'] = 'Error';
            $data['title_menu'] = 'Error';
            $data['errorpages'] = 'Not Authorized!';
            //insert log
            $syslog->log_insert('E', $data['url_menu'], 'Not Authorized!' . ' - Add -' . $data['url_menu'], '0');
            //return error page
            return view("pages.errorpages", $data);
        }
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store($data)
    {

        if (request()->mnopgsid) {
            DB::table('mn_onprogress')->where('id', request()->mnopgsid)->delete();
        }

        // function helper
        $data['format'] = new Format_Helper;

        $syslog = new Function_Helper;
        //list data table
        $data['table_header'] = DB::table('sys_table')->where(['gmenu' => $data['gmenuid'], 'dmenu' => $data['dmenu'], 'show' => '1'])->orderBy('urut')->get();
        $data['table_primary'] = DB::table('sys_table')->where(['gmenu' => $data['gmenuid'], 'dmenu' => $data['dmenu'], 'primary' => '1'])->orderBy('urut')->get();
        $sys_id = DB::table('sys_id')->where('dmenu', $data['dmenu'])->where('isactive', '1')->orderBy('urut', 'ASC')->first();

        //check decrypt
        try {
            $id = decrypt($data['idencrypt']);
        } catch (DecryptException $e) {
            $id = "";
        }

        //cek data primary key
        $wherekey = [];
        $idtrans = '';
        foreach ($data['table_primary'] as $key) {
            $wherekey[$key->field] = request()->{$key->field};
            $idtrans = ($idtrans == '') ? $idtrans = request()->{$key->field} : $idtrans . ',' . request()->{$key->field};
        }
        $data_key = DB::table($data['tabel'])->where($wherekey)->first();

        //get data validate
        foreach (
            $data['table_header']->map(function ($item) {
                return (array) $item;
            }) as $item
        ) {
            $primary = false;
            $generateid = false;
            foreach ($data['table_primary'] as $p) {
                $primary == false
                    ? ($p->field == $item['field']
                        ? ($primary = true)
                        : ($primary = false))
                    : '';
                $generateid == false
                    ? ($p->generateid != ''
                        ? ($generateid = true)
                        : ($generateid = false))
                    : '';
            }
            if ($primary  && $sys_id) {
                $validate[$item['field']] = '';
            } elseif ($primary && !$data_key) {
                $validate[$item['field']] = '';
            } else {
                $validate[$item['field']] = $item['validate'];
            }
        }
        //validasi data
        $attributes = request()->validate(
            $validate,
            [
                'required' => ':attribute tidak boleh kosong',
                'unique' => ':attribute sudah ada',
                'min' => ':attribute minimal :min karakter',
                'max' => ':attribute maksimal :max karakter',
                'email' => 'format :attribute salah',
                'mimes' => ':attribute format harus :values',
                'between' => ':attribute diisi antara :min sampai :max',
            ]
        );

        // Convert date attributes to SQL format (yyyy-mm-dd)
        foreach ($attributes as $key => $value) {
            if (preg_match('/\d{2}\/\d{2}\/\d{4}/', $value)) {
                $dateParts = explode('/', $value);
                $attributes[$key] = $dateParts[2] . '-' . $dateParts[1] . '-' . $dateParts[0];
            }
        }

        $attributes['status'] = 'Not Done';

        if (request()->duration == 'year') {
            $attributes['reminder'] = $attributes['reminder'] * 52;
        } elseif (request()->duration == 'month') {
            $attributes['reminder'] = $attributes['reminder'] * 4;
        }

        // Convert all string type values in $attributes to uppercase
        foreach ($attributes as $key => $value) {
            if (is_string($value)) {
                $attributes[$key] = strtoupper($value);
            }
        }


        //check password
        if (isset($attributes['password'])) {
            //encrypt password
            $new_password = bcrypt($attributes['password']);
            $attributes['password'] = $new_password;
        }
        // check data image and file
        $data['image'] = DB::table('sys_table')->where(['gmenu' => $data['gmenuid'], 'dmenu' => $data['dmenu']])->whereIn('type', ['image', 'file'])->get();

        //list data
        $data['table_header'] = DB::table('sys_table')->where(['gmenu' => $data['gmenuid'], 'dmenu' => $data['dmenu'],  'list' => '1'])->orderBy('urut')->get();
        $data['table_detail'] = DB::table($data['tabel'])->get();
        $data['table_primary_generate'] = DB::table('sys_table')->where(['gmenu' => $data['gmenuid'], 'dmenu' => $data['dmenu'], 'primary' => '1'])->orderBy('urut')->first();

        //check data Generate ID
        if ($sys_id) {
            //set ID from generate id
            $insert_data = DB::table($data['tabel'])->insert([$data['table_primary_generate']->field => $data['format']->IDFormat($data['dmenu'])] + $attributes + ['user_create' => session('username')]);
        } else {
            // Insert data and retrieve the auto-incremented ID
            $insert_data = DB::table($data['tabel'])->insertGetId($attributes + ['user_create' => session('username')]);
        }

        $request = request()->all();
        
        $search_file = [];
        if (!empty($request['files'])) {
            $temp_files = $request['files'];
            
            foreach ($temp_files as $temp_file) {
                // Decode the JSON string into an array
                $temp_data = json_decode($temp_file, true);
                
                if (is_array($temp_data)) {
                        
                        if (isset($temp_data['file'], $temp_data['folder'])) {
                            
                            $search_file[] = TemporaryFiles::where('folder', $temp_data['folder'])->where('file', $temp_data['file'])->first();
                            
                            TemporaryFiles::where('folder', $temp_data['folder'])->where('file', $temp_data['file'])->delete();
                            Storage::copy('tmp/' . $temp_data['folder'] . '/' . $temp_data['file'], 'softcopy-legalitas/' . $temp_data['file']);
                            Storage::deleteDirectory('tmp/' . $temp_data['folder']);
                            
                            $filedata = [
                                'file' => $temp_data['file'],
                                'id_legalitas' => $insert_data,
                            ];
                            
                            $insert_file = DB::table('mn_softcopy_legalitas')->insert(['id_legalitas' => $filedata['id_legalitas'], 'file' => $filedata['file']]);
                        }
                }
            }
        }
        // $request = request()->all();
        // $search_file = [];
        // if (!empty($request['files'])) {
        //     $temp_files = $request['files'];
        //     foreach ($temp_files as $temp_file) {
        //         // Decode the JSON string into an array
        //         $temp_data = json_decode($temp_file, true);

        //         if (is_array($temp_data)) {
        //             foreach ($temp_data as $file) {
        //                 if (isset($file['file'], $file['folder'])) {
        //                     $search_file[] = TemporaryFiles::where('folder', $file['folder'])->where('file', $file['file'])->first();
        //                     TemporaryFiles::where('folder', $file['folder'])->where('file', $file['file'])->delete();
        //                     Storage::copy('tmp/' . $file['folder'] . '/' . $file['file'], 'softcopy-legalitas/' . $file['file']);
        //                     Storage::delete('tmp/' . $file['folder']);
        //                     $filedata = [
        //                         'file' => $file['file'],
        //                         'id_legalitas' => $insert_data,
        //                     ];
        //                     $insert_file = DB::table('mn_softcopy_legalitas')->insert($filedata + ['user_create' => session('username')]);
        //                 }
        //             }
        //         }
        //     }
        // }


        //check insert
        if (!is_null($insert_data)) {
            //insert sys_log
            $syslog->log_insert('C', $data['dmenu'], 'Created : ' . $idtrans, '1');
            // Set a session message
            Session::flash('message', 'Tambah Data Berhasil!');
            Session::flash('class', 'success');
            // return page menu
            return redirect($data['url_menu'])->with($data);
        } else {
            //insert sys_log
            $syslog->log_insert('E', $data['dmenu'], 'Create Error', '0');
            // Set a session message
            Session::flash('message', 'Tambah Data Gagal!');
            Session::flash('class', 'danger');
            // return page menu
            return redirect($data['url_menu'])->with($data);
        };
    }
    /**
     * Display the specified resource.
     */
    public function show($data)
    {
        //list data table
        $data['table_header'] = DB::table('sys_table')->where(['gmenu' => $data['gmenuid'], 'dmenu' => $data['dmenu'],  'filter' => '1', 'show' => '1'])->orderBy('urut')->get();
        $data['table_primary'] = DB::table('sys_table')->where(['gmenu' => $data['gmenuid'], 'dmenu' => $data['dmenu'], 'primary' => '1'])->orderBy('urut')->get();

        //check decrypt
        try {
            $id = decrypt($data['idencrypt']);
        } catch (DecryptException $e) {
            $id = "";
        }
        // data primary key
        $primaryArray = explode(':', $id);
        $wherekey = [];
        $i = 0;
        foreach ($data['table_primary'] as $key) {
            $wherekey[$key->field] = $primaryArray[$i];
            $i++;
        }
        $list = DB::table($data['tabel'])
            ->join('mst_kategori', 'mn_legalitas.id_kategori', '=', 'mst_kategori.id')
            ->where('mn_legalitas.id', $wherekey)
            ->select('mn_legalitas.*', 'mst_kategori.nama')
            ->first();

        // check data list
        if ($list) {
            $data['list'] = $list;
            $data['file'] = DB::table('mn_softcopy_legalitas')->where('id_legalitas', $data['list']->id)->get();
            // return page menu
            return view($data['url'], $data);
        } else {
            //if not exist
            $data['url_menu'] = 'error';
            $data['title_group'] = 'Error';
            $data['title_menu'] = 'Error';
            $data['errorpages'] = 'Not Found!';
            //return error page
            return view("pages.errorpages", $data);
        }
    }

    public function updateData($data)
    {
        $id = request()->id;
        $updateStatus = DB::table('mn_legalitas')
            ->where('id', $id)
            ->update(['status' => 'DONE']);

        if ($updateStatus) {
            $message = 'Berhasil';
            return json_encode($message);
        } else {
            $message = 'Gagal';
            return json_encode($message);
        }
    }

    public function deleteFile($data)
    {

        $id = request()->id;

        $data=DB::table('mn_softcopy_legalitas')
            ->where('id', $id)
            ->get();

        $file = DB::table('mn_softcopy_legalitas')
            ->where('id', $id)
            ->delete();

        Storage::delete('softcopy-legalitas/' . $data[0]->file);

        if ($file) {
            $message = 'Berhasil';
            return json_encode($message);
        } else {
            $message = 'Gagal';
            return json_encode($message);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($data)
    {
        // function helper
        $syslog = new Function_Helper;
        //list data table
        $data['table_header'] = DB::table('sys_table')->where(['gmenu' => $data['gmenuid'], 'dmenu' => $data['dmenu'],  'filter' => '1', 'show' => '1'])->orderBy('urut')->get();
        $data['table_primary'] = DB::table('sys_table')->where(['gmenu' => $data['gmenuid'], 'dmenu' => $data['dmenu'], 'primary' => '1'])->orderBy('urut')->get();
        //check decrypt
        try {
            $id = decrypt($data['idencrypt']);
        } catch (DecryptException $e) {
            $id = "";
        }
        // data primary key
        $primaryArray = explode(':', $id);
        $wherekey = [];
        $i = 0;
        foreach ($data['table_primary'] as $key) {
            $wherekey[$key->field] = $primaryArray[$i];
            $i++;
        }
        // $list = DB::table($data['tabel'])->where($wherekey)->first();
        $files = DB::table('mn_softcopy_legalitas')->where('id_legalitas', $wherekey['id'])->get();

        $list = DB::table($data['tabel'])
            ->join('mst_kategori', 'mn_legalitas.id_kategori', '=', 'mst_kategori.id')
            ->where('mn_legalitas.id', $wherekey)
            ->select('mn_legalitas.*', 'mst_kategori.nama')
            ->first();

        // check data list
        if ($list || $files) {
            //check athorization access edit
            if ($data['authorize']->edit == '1') {
                $data['list'] = $list;

                $tempFiles = [];
                // foreach ($files as $file) {
                //     $filePath = storage_path("app/public/softcopy-legalitas/{$file->file}");
            
                //     // Copy file to tmp folder
                //     $tempFolder = uniqid('temp_', true);
                //     $tempFilePath = storage_path("app/public/tmp/{$tempFolder}/{$file->file}");
                    
                //     // Create temporary folder if it doesn't exist
                //     if (!file_exists(storage_path("app/public/tmp/{$tempFolder}"))) {
                //         mkdir(storage_path("app/public/tmp/{$tempFolder}"), 0777, true);
                //     }
            
                //     // Copy the file to the temporary directory
                //     copy($filePath, $tempFilePath);
            
                //     // Add to the temporary files array
                //     $tempFiles[] = [
                //         'file' => $file->file,
                //         'folder' => $tempFolder,
                //     ];
                // }

                $data['files'] = $files;
                // $data['tempfiles'] = $tempFiles;


                // return page menu
                return view($data['url'], $data);
            } else {
                //if not athorize
                $data['url_menu'] = $data['url_menu'];
                $data['title_group'] = 'Error';
                $data['title_menu'] = 'Error';
                $data['errorpages'] = 'Not Authorized!';
                //insert log
                $syslog->log_insert('E', $data['url_menu'], 'Not Authorized!' . ' - Edit -' . $data['url_menu'], '0');
                //return error page
                return view("pages.errorpages", $data);
            }
        } else {
            //if not exist
            $data['url_menu'] = 'error';
            $data['title_group'] = 'Error';
            $data['title_menu'] = 'Error';
            $data['errorpages'] = 'Not Found!';
            //return error page
            return view("pages.errorpages", $data);
        }
    }
    /**
     * Update the specified resource in storage.
     */
    public function update($data)
    {
        // function helper
        $syslog = new Function_Helper;
        //check decrypt
        try {
            $id = decrypt($data['idencrypt']);
        } catch (DecryptException $e) {
            $id = "";
        }
        //list data table
        $data['table_primary'] = DB::table('sys_table')->where(['gmenu' => $data['gmenuid'], 'dmenu' => $data['dmenu'], 'primary' => '1'])->orderBy('urut')->get();
        // data primary key
        $primaryArray = explode(':', $id);
        $wherekey = [];
        $wherenotkey = [];
        $i = 0;
        foreach ($data['table_primary'] as $key) {
            $wherekey[$key->field] = $primaryArray[$i];
            $wherenotkey[] = $key->field;
            $i++;
        }
        //list data
        $data['table_header'] = DB::table('sys_table')->where(['gmenu' => $data['gmenuid'], 'dmenu' => $data['dmenu'], 'filter' => '1', 'show' => '1'])->whereNotIn('field', $wherenotkey)->orderBy('urut')->get();
        //get data validate
        foreach (
            $data['table_header']->map(function ($item) {
                return (array) $item;
            }) as $item
        ) {
            //If Data Unique
            if ($item['primary'] == '2') {
                $i = 0;
                $rule = [];
                //set Rule Unique
                foreach ($data['table_primary'] as $key) {
                    $rule = array_merge($rule, [Rule::unique($data['tabel'], $item['field'])->ignore($primaryArray[$i], $key->field)]);
                    $i++;
                }
                $primarykey = explode('|', $item['validate']);
                $p = [$primarykey[0]];
                for ($i = 1; $i < count($primarykey); $i++) {
                    $p = array_merge($p, [$primarykey[$i]]);
                }
                //set validate
                $validate[$item['field']] = array_merge($p, $rule);
            } else if ($item['field'] == 'password' && request()->email && empty(request()->password)) {
                unset($validate[$item['field']]);
            } else {
                $validate[$item['field']] = $item['validate'];
            }
        }
        //validasi data
        $attributes = request()->validate(
            $validate,
            [
                'required' => ':attribute tidak boleh kosong',
                'unique' => ':attribute sudah ada',
                'min' => ':attribute minimal :min karakter',
                'max' => ':attribute maksimal :max karakter',
                'email' => 'format :attribute salah',
                'mimes' => ':attribute rormat harus :values',
                'between' => ':attribute diisi antara :min sampai :max'
            ]
        );

        foreach ($attributes as $key => $value) {
            if (preg_match('/\d{2}\/\d{2}\/\d{4}/', $value)) {
                $dateParts = explode('/', $value);
                $attributes[$key] = $dateParts[2] . '-' . $dateParts[1] . '-' . $dateParts[0];
            }
        }

        foreach ($attributes as $key => $value) {
            if (is_string($value)) {
                $attributes[$key] = strtoupper($value);
            }
        }

        if (request()->duration == 'year') {
            $attributes['reminder'] = $attributes['reminder'] * 52;
        } elseif (request()->duration == 'month') {
            $attributes['reminder'] = $attributes['reminder'] * 4;
        }

        if (request()->extendtime == 'month') {
            $attributes['extend'] = $attributes['extend'] * 4;
        } elseif (request()->extendtime == 'year') {
            $attributes['extend'] = $attributes['extend'] * 52;
        }

        //data password
        if (isset($attributes['password'])) {
            //encryp password
            $new_password = bcrypt($attributes['password']);
            $attributes['password'] = $new_password;
        }
        // check data image and file
        $data['image'] = DB::table('sys_table')->where(['gmenu' => $data['gmenuid'], 'dmenu' => $data['dmenu']])->whereIn('type', ['image', 'file'])->get();
        foreach ($data['image'] as $img) {
            if (request()->file($img->field)) {
                $attributes[$img->field] = request()->file($img->field)->store($data['tabel']);
            }
        }

        //list data 
        $data['table_header'] = DB::table('sys_table')->where(['gmenu' => $data['gmenuid'], 'dmenu' => $data['dmenu'],  'list' => '1'])->orderBy('urut')->get();
        $data['table_detail'] = DB::table($data['tabel'])->get();

        // Update data by id
        $updateData = DB::table($data['tabel'])->where($wherekey)->update($attributes + ['user_update' => session('username')]);

        $request = request()->all();
        $search_file = [];
        $insert_file = null;
        if (!empty($request['files'])) {
            $existingFiles = DB::table('mn_softcopy_legalitas')->where('id_legalitas', $wherekey['id'])->get();
            // if (count($existingFiles) >= 1) {
            //     foreach ($existingFiles as $existingFile) {
            //         Storage::delete('softcopy-legalitas/'.$existingFile->file); // Remove old file
            //     }
            //     DB::table('mn_softcopy_legalitas')->where('id_legalitas', $wherekey['id'])->delete();
            // }
            $temp_files = $request['files'];
            
            foreach ($temp_files as $temp_file) {
                // Decode the JSON string into an array
                $temp_data = json_decode($temp_file, true);
                
                if (is_array($temp_data)) {
                    
                        if (isset($temp_data['file'], $temp_data['folder'])) {
                            $search_file[] = TemporaryFiles::where('folder', $temp_data['folder'])->where('file', $temp_data['file'])->first();
                            
                            TemporaryFiles::where('folder', $temp_data['folder'])->where('file', $temp_data['file'])->delete();
                            Storage::copy('tmp/' . $temp_data['folder'] . '/' . $temp_data['file'], 'softcopy-legalitas/' . $temp_data['file']);
                            Storage::deleteDirectory('tmp/' . $temp_data['folder']);
                            
                            $filedata = [
                                'file' => $temp_data['file'],
                                'id_legalitas' => $wherekey['id'],
                            ];
                            
                            $insert_file = DB::table('mn_softcopy_legalitas')->insert(['id_legalitas' => $filedata['id_legalitas'], 'file' => $filedata['file']]);
                        }
                }
            }
        }


        // $storedFiles = [];
        // if (request()->hasFile('files')) {
        //     $existingFiles = DB::table('mn_softcopy_legalitas')->where('id_legalitas', $wherekey['id'])->get();
        //     if (count($existingFiles) >= 1) {
        //         foreach ($existingFiles as $existingFile) {
        //             Storage::delete($existingFile->file); // Remove old file
        //         }
        //         DB::table('mn_softcopy_legalitas')->where('id_legalitas', $wherekey['id'])->delete();
        //     }
        // }

        // if (request()->hasFile('files')) {
        //     foreach (request()->file('files') as $file) {
        //         $storedFiles[] = $file->storeAs('softcopy-legalitas', $file->getClientOriginalName());
        //     }

        //     if (count($storedFiles) >= 1) {
        //         foreach ($storedFiles as $file) {
        //             $storeFile = DB::table('mn_softcopy_legalitas')->insert(['id_legalitas' => $wherekey['id'], 'file' => $file]);
        //         }
        //     }
        // }



        //check update
        if ($updateData || $insert_file) {
            //insert sys_log
            $syslog->log_insert('U', $data['dmenu'], 'Updated : ' . $id, '1');
            // Set a session message
            Session::flash('message', 'Edit User Berhasil!');
            Session::flash('class', 'success');
            // return page menu
            return redirect($data['url_menu'])->with($data);
        } else {
            //insert sys_log
            $syslog->log_insert('E', $data['dmenu'], 'Update Error', '0');
            // Set a session message
            Session::flash('message', 'Edit User Gagal!');
            Session::flash('class', 'danger');
            //return error page
            return redirect($data['url_menu'])->with($data);
        };
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy($data)
    {
        // function helper
        $syslog = new Function_Helper;
        //list data
        $data['table_primary'] = DB::table('sys_table')->where(['gmenu' => $data['gmenuid'], 'dmenu' => $data['dmenu'], 'primary' => '1'])->orderBy('urut')->get();
        $data['table_header'] = DB::table('sys_table')->where(['gmenu' => $data['gmenuid'], 'dmenu' => $data['dmenu'],  'list' => '1'])->orderBy('urut')->get();
        $data['table_detail'] = DB::table($data['tabel'])->get();
        //check decrypt
        try {
            $id = decrypt($data['idencrypt']);
        } catch (DecryptException $e) {
            $id = "";
        }
        // data primary key
        $primaryArray = explode(':', $id);
        $wherekey = [];
        $i = 0;
        foreach ($data['table_primary'] as $key) {
            $wherekey[$key->field] = $primaryArray[$i];
            $i++;
        }
        // list data update
        $list = DB::table($data['tabel'])->where($wherekey)->first();
        // Update data by id
        $updateData = DB::table($data['tabel'])->where($wherekey)->update(['isactive' => ($list->isactive == '1') ? '0' : '1']);
        // check update
        if ($updateData) {
            //insert sys_log
            $syslog->log_insert('D', $data['dmenu'], ($list->isactive == '1') ? 'Deleted : ' . $id : 'UnDeleted : ' . $id, '1');
            // Set a session message
            Session::flash('message', ($list->isactive == '0') ? 'Aktif Data Berhasil!' : 'NonAktif Data Berhasil!');
            Session::flash('class', 'success');
            // return page menu
            return redirect($data['url_menu'])->with($data);
        } else {
            //insert sys_log
            $syslog->log_insert('E', $data['dmenu'], ($list->isactive == '1') ? 'Delete Error : ' . $id : 'UnDelete Error : ' . $id, '0');
            // Set a session message
            Session::flash('message', ($list->isactive == '0') ? 'Aktif Data Gagal!' : 'NonAktif Data Gagal!');
            Session::flash('class', 'danger');
            //return error page
            return redirect($data['url_menu'])->with($data);
        }
    }

    public function tmpUpload()
    {
        $uploadedFiles = [];

        if (request()->hasFile('files')) {
            $files = request()->file('files');
            $folder = uniqid('file', true);

            foreach ($files as $file) {
                $file_name = $file->getClientOriginalName();

                // Simpan file di direktori sementara
                $filePath = $file->storeAs('tmp/' . $folder, $file_name, 'public');
                TemporaryFiles::create([
                    'folder' => $folder,
                    'file' => $file_name,
                ]);

                // Tambahkan detail file ke respons
                $uploadedFiles[] = [
                    'file' => $file_name,
                    'folder' => $folder,
                    'url' => asset('storage/' . $filePath),
                ];
            }

            // Kembalikan JSON dengan detail file
            return response()->json($uploadedFiles[0], 200); // Kirim hanya file pertama jika single upload
        }

        return response()->json(['error' => 'No files uploaded'], 400);
    }

    public function tmpDelete()
    {
        $test = json_decode(request()->getContent(), true);
        $tmp_file = TemporaryFiles::where('folder', $test[0]['folder'])->where('file', $test[0]['file'])->first();
        $tmp_file->delete();
        Storage::deleteDirectory('tmp/' . $test[0]['folder']);
    }

    public function filedelete() {

    }

    public function tmpLoad($foldername,$filename)
    {
        // dd($foldername, $filename);  
        // Locate the file in the temporary storage based on the filename parameter
        $filePath = storage_path('app/public/tmp/' . $foldername . '/' . $filename);

        if (file_exists($filePath)) {
            // Get file content as a stream
            return response()->file($filePath);
        }
        // Return an error if the file doesn't exist
        return response()->json(['error' => 'File not found'], 404);
    }
}