import PerfectScrollbar from 'perfect-scrollbar';
// import * as FilePond from 'filepond';
// import FilePondPluginFileValidateSize from 'filepond-plugin-file-validate-size';
// import FilePondPluginFileValidateType from 'filepond-plugin-file-validate-type';
window.PerfectScrollbar = PerfectScrollbar;

// // Register the plugins
// FilePond.registerPlugin(FilePondPluginFileValidateSize, FilePondPluginFileValidateType);

// // Create a FilePond instance on a file input
// FilePond.create(document.querySelector('input[type="file"]'));

require('./bootstrap');
require('./custom')