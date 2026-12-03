<?php

if(!function_exists('get_mysql_version')) {
	function get_mysql_version() {
		$mysql_info = explode(' ', mysqli_get_client_info());
		$mysql_version = isset($mysql_info[1]) ? $mysql_info[1] : false;
		$mysql_version_number = explode('-', $mysql_version)[0];

		if ($mysql_version_number) {
			return $mysql_version_number;
		} else if (isset($mysql_info[0])) {
			return (int)substr($mysql_info[0], 0, 3);
		}

		return 5;
	}
}

if(!function_exists('get_database_config')) {
	function get_database_config($param = '') {
		if(file_exists($file_path = APPPATH.'/config/database.php'))
		{
			include($file_path);
		}

		if(isset($db[$active_group][$param])) {
			return $db[$active_group][$param];
		}
	}
}

if(!function_exists('redirect_back')) {
	function redirect_back($url = '')
	{
	    if(isset($_SERVER['HTTP_REFERER']))
	    {
	        header('Location: '.$_SERVER['HTTP_REFERER']);
	    }
	    else
	    {
	        redirect($url);
	    }
	    exit;
	}
}

if(!function_exists('db_get_all_data')) {
	function db_get_all_data($table_name = null, $where = false) {
		$ci =& get_instance();
		if ($where) {
			$ci->db->where($where);
		}
	  	$query = $ci->db->get($table_name);

	    return $query->result();
	}
}

if(!function_exists('is_image')) {
	function is_image($filename = '') {
		$array = explode('.', $filename);
		$extension = strtolower(end($array));
		$list_image_ext = ['', 'png', 'jpg', 'jpeg', 'gif'];

		if (array_search($extension, $list_image_ext)) {
			return TRUE;
		}

		return FALSE;
	}
}

if(!function_exists('clean_snake_case')) {
	function clean_snake_case($text = '') {
		$text = preg_replace('/_/', ' ', $text);

		return $text;
	}
}

if(!function_exists('get_group_user')) {
	function get_group_user($id_user = '') {
		return get_user_groups($id_user);
	}
}

if(!function_exists('get_user_data')) {
	function get_user_data($field_name = '') {
		$ci =& get_instance();
		$user_id = $ci->session->userdata('id');
		if ($user_id) {
			if (empty($field_name)) {
				return $ci->aauth->get_user($user_id);
			} else {
				return $ci->aauth->get_user($user_id)->$field_name;
			}
		}

		return false;
	}
}

if(!function_exists('is_allowed')) {
	function is_allowed($permission, Closure $func) {
		$ci =& get_instance();
		$reflection = new ReflectionFunction($func);
		$arguments  = $reflection->getParameters();


		if ($ci->aauth->is_allowed($permission)) {
			call_user_func($func, $arguments);
		} else {
			ob_start();
			call_user_func($func, $arguments);
			$buffer = ob_get_contents();
			ob_end_clean();

		}
	}
}

if(!function_exists('message_flash')) {
	function message_flash($message, $type) {
		$ci =& get_instance();
		$ci->session->set_flashdata('f_message', $message);
		$ci->session->set_flashdata('f_type', $type);
	}
}

if(!function_exists('display_menu_module')) {
	function display_menu_module($parent, $level, $menu_type, $ignore_active = false) {
		$ci =& get_instance();
		$ci->load->database();
		$ci->load->model('menu/model_menu');
		$menu_type_id = $ci->model_menu->get_id_menu_type_by_flag($menu_type);
	    $result = $ci->db->query("SELECT a.id, a.label, a.type, a.active, a.link, Deriv1.Count FROM `menu` a  LEFT OUTER JOIN (SELECT parent, COUNT(*) AS Count FROM `menu` GROUP BY parent) Deriv1 ON a.id = Deriv1.parent WHERE a.menu_type_id = ".$menu_type_id." AND a.parent=" . $parent." ".($ignore_active ? '' : 'and active = 1')." order by `sort` ASC")->result();

		$ret = '';
		$display_menu_dropdown = function($row = null){
			return '<div class="dropdown  pull-right">
					    <a class="dropdown-toggle" type="button" data-toggle="dropdown"><i class="fa fa-cog "></i>
					    <span class="caret"></span></a>
					    <ul class="dropdown-menu">
					      <li><a class="remove-data" href="javascript:void()" data-href="'.site_url('administrator/menu/delete/'.$row->id).'"><i class="fa fa-trash btn-action"></i> <span class="text-danger">Delete</span></a></li>
					      <li><a href="'.site_url('administrator/menu/edit/'.$row->id).'"><i class="fa fa-pencil btn-action"></i> Edit</a></li> 
					      '.($row->type != 'label' ?'
					      <li><a href="'.site_url('administrator/menu/add/'.app()->uri->segment(4).'?parent='.$row->id).'"><i class="fa fa-level-down btn-action"></i> Add child</a></li>
					      ' : '').'
					    </ul>
					  </div>';
		};
	    if ($result) {
		    $ret .= '<ol class="dd-list">';
		   	foreach ($result as $row) {
		        if ($row->Count > 0) {
		        	 $ret .= '<li class="dd-item dd3-item '.($row->active ? '' : 'menu-toggle-activate_inactive').' menu-toggle-activate" data-id="'.$row->id.'" data-status="'.$row->active.'">';

		        	if ($row->type != 'label') {
		        		$ret .= '<div class="dd-handle dd3-handle dd-handles"></div>';
		            	$ret .= '<div class="dd3-content">'._ent($row->label);
		        	} else{
		        		$ret .= '<div class="dd-handle dd3-handle dd-handles dd-handle-label"></div>';
		            	$ret .= '<div class="dd3-content "><b>'._ent($row->label).'</b>';
		        	}

		        	
		           
		            $ret .= $display_menu_dropdown($row);

		            $ret .= '</div>';
					$ret .= display_menu_module($row->id, $level + 1, $menu_type, $ignore_active);
					$ret .= "</li>";
		        } elseif ($row->Count==0) {
		            $ret .= '<li class="dd-item dd3-item '.($row->active ? '' : 'menu-toggle-activate_inactive').' menu-toggle-activate" data-id="'.$row->id.'" data-status="'.$row->active.'">';

		        	if ($row->type != 'label') {
		        		$ret .= '<div class="dd-handle dd3-handle dd-handles"></div>';
		            	$ret .= '<div class="dd3-content">'._ent($row->label);
		        	} else{
		        		$ret .= '<div class="dd-handle dd3-handle dd-handles dd-handle-label"></div>';
		        		
		            	$ret .= '<div class="dd3-content  "><b>'._ent($row->label).'</b>';
		        	}

		          
		            $ret .= $display_menu_dropdown($row);



					$ret .= '</div></li>';
		        }
		    }
		    $ret .= "</ol>";
	    }

	    return $ret;
	}
}

if(!function_exists('display_menu_admin')) {
	function display_menu_admin($parent, $level) {
		$ci =& get_instance();
		$ci->load->database();
		$ci->load->model('menu/model_menu');
	    $result = $ci->db->query("SELECT a.id, a.label,a.icon_color, a.type, a.link,a.icon, Deriv1.Count FROM `menu` a  LEFT OUTER JOIN (SELECT parent, COUNT(*) AS Count FROM `menu` GROUP BY parent) Deriv1 ON a.id = Deriv1.parent WHERE a.menu_type_id = 1 AND a.parent=" . $parent." and active = 1  order by `sort` ASC")->result();

		$ret = '';
	    if ($result) {
	    	if (($level > 1) AND ($parent > 0) ) {
		    	$ret .= '<ul class="treeview-menu">';
	    	} else {
	    		$ret = '';
	    	}
		   	foreach ($result as $row) {
				
				$row->link = parse_nav_url($row->link);		   

		   		$perms = 'menu_'.strtolower(str_replace(' ', '_', $row->label));

		   		$links = explode('/', $row->link);

				$segments = array_slice($ci->uri->segment_array(), 0, count($links));

		   		if (implode('/', $segments) == implode('/', $links)) {
		   			$active = 'active';
		   		} else {
		   			// Fallback: scoped URL administrator/program_anggaran/{sd|smp|sma|ft}
		   			// harus match menu item dengan link administrator/program_anggaran_{scope}
		   			// (untuk konsistensi active state antara submodule asli dan route scoped).
		   			$active = '';
		   			$full_segments = $ci->uri->segment_array();
		   			if (count($links) >= 2
		   				&& isset($full_segments[0], $full_segments[1], $full_segments[2])
		   				&& $links[0] === 'administrator'
		   				&& $full_segments[0] === 'administrator'
		   				&& $full_segments[1] === 'program_anggaran'
		   				&& in_array($full_segments[2], array('sd', 'smp', 'sma', 'ft'))
		   				&& isset($links[1])
		   				&& $links[1] === 'program_anggaran_' . $full_segments[2]) {
		   				$active = 'active';
		   			}
		   		}
		   		$link = filter_var($row->link, FILTER_VALIDATE_URL) ? $row->link : base_url($row->link);
		   		if ($row->type == 'label') {
		   			if ($ci->aauth->is_allowed($perms)) {
		        		$ret .= '<li class="header treeview">'._ent($row->label).'</li>';
		        	}
		   		} else {
			        if ($row->Count > 0) {
			        	if ($ci->aauth->is_allowed($perms)) {
				        	$ret .= '<li class="treeview '.$active.' "> 
										        	<a href="#">';

							if ($parent) {
								$ret .= '<i class="fa fa-circle-o '._ent($row->icon_color).'"></i> <span>'._ent($row->label).'</span>
									            <span class="pull-right-container">
									              <i class="fa fa-angle-left pull-right"></i>
									            </span>
									          </a>';
							} else {
								$ret .= '<i class="fa '._ent($row->icon).' '._ent($row->icon_color).'"></i> <span>'._ent($row->label).'</span>
									            <span class="pull-right-container">
									              <i class="fa fa-angle-left pull-right"></i>
									            </span>
									          </a>';
							}

							$ret .= display_menu_admin($row->id, $level + 1);
							$ret .= "</li>";
						}
			        } elseif ($row->Count==0) {
			           if ($ci->aauth->is_allowed($perms)) {
							$ret .= '<li class="'.$active.' "> 
										        	<a href="'.$link.'">';

							if ($parent) {
								$ret .= '<i class="fa fa-circle-o '._ent($row->icon_color).'"></i> <span>'._ent($row->label).'</span>
									            <span class="pull-right-container"></i>
									            </span>
									          </a>';
							} else {
								$ret .= '<i class="fa '._ent($row->icon).' '._ent($row->icon_color).'"></i> <span>'._ent($row->label).'</span>
									            <span class="pull-right-container"></i>
									            </span>
									          </a>';
							}

							$ret .= "</li>";
						}
			        }
		   		}
		    	if ($row->link == ADMIN_NAMESPACE_URL . '/extension') {
		    		$ret .= cicool()->getSidebar();
		    	}
		    }
		    if ($level != 1) {
		    	$ret .= '</ul>';
	    	}

	    }



	    return $ret;
	}
}

if(!function_exists('set_message')) {
	function set_message($message = null, $type = 'success') {
		$ci =& get_instance();

		$ci->session->set_flashdata('f_message', $message);
        $ci->session->set_flashdata('f_type', $type);
	}
}

if(!function_exists('form_builder')) {
	function form_builder($id = 0) {
		$ci =& get_instance();
		
		$model_form = $ci->load->model('form/model_form');
		$form = $ci->model_form->find($id);

		if ($form) {
			$form_name = strtolower($form->table_name);
			$ci->template->title($form->title);

			return $ci->load->view('form/public/'.$form_name.'/' .$form_name, [], true);
		} else {
			return false;
		}
	}
}

if(!function_exists('get_icon_file')) {
	function get_icon_file($file_name = '') {
		$extension_list = [
			'avi' => ['avi'], 
			'css' => ['css'], 
			'csv' => ['csv'], 
			'eps' => ['eps'], 
			'html' => ['html', 'htm'], 
			'jpg' => ['jpg', 'jpeg'], 
			'mov' => ['mov', 'mp4', '3gp'], 
			'mp3' => ['mp3'], 
			'pdf' => ['pdf'], 
			'png' => ['png'], 
			'ppt' => ['ppt', 'pptx'], 
			'rar' => ['rar'], 
			'raw' => ['raw'], 
			'ttf' => ['ttf'],
			'txt' => ['txt'], 
			'wav' => ['wav'], 
			'xls' => ['xls', 'xlsx'], 
			'zip' => ['zip'], 
			'doc' => ['docx', 'doc']
		];

		$file_name_arr = explode('.', $file_name);
		if (is_array($file_name_arr)) {
			foreach ($extension_list as $ext => $list_ext) {
				if (in_array(end($file_name_arr), $list_ext)) {
					return BASE_ASSET . 'img/icon/' . $ext . '.png'; 
				}
			}
		}

		return BASE_ASSET . 'img/icon/any.png';
	}
}

if(!function_exists('check_is_image_ext')) {
	function check_is_image_ext($file_name = '') {
		$extension_list = [
			'jpg' => ['jpg', 'jpeg'], 
			'png' => ['png']
		];

		$file_name_arr = explode('.', $file_name);
		if (is_array($file_name_arr)) {
			foreach ($extension_list as $ext => $list_ext) {
				if (in_array(end($file_name_arr), $list_ext)) {
					return $file_name;
				}
			}
		}

		return get_icon_file($file_name);
	}
}

if(!function_exists('build_rules')) {
	function build_rules($delimiter = '|', $rules = []) {
		if (count($rules)) {
			return $delimiter.implode($delimiter, $rules);
		}
	}
}

if(!function_exists('_ent')) {
	function _ent($string = null) {
		return htmlentities($string);
	}
}

if(!function_exists('dd')) {
	function dd($array) {
		echo '<pre>';
		print_r($array);
		echo '</pre>';
	}
}


if(!function_exists('get_captcha')) {
	function get_captcha($string = null) {
		$ci =& get_instance();
		$ci->load->helper('captcha');

		$vals = array(
		        'img_path'      => './captcha/',
		        'img_url'       => base_url('/captcha/'),
		        'font_path'     => FCPATH . '/asset/font/captcha.ttf',
		        'img_width'     => '150',
		        'img_height'    => 30,
		        'expiration'    => 7200,
		        'word_length'   => 4,
		        'font_size'     => 15,
		        'img_id'        => 'image-captcha',
		        'pool'          => '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ',

		        // White background and border, black text and red grid
		        'colors'        => array(
		                'background' => array(255, 255, 255),
		                'border' => array(255, 255, 255),
		                'text' => array(0, 0, 0),
		                'grid' => array(190, 190, 190)
		        )
		);

		$cap = create_captcha($vals);
		$expiration = time() - 7200; // Two hour limit
		$ci->db->where('captcha_time < ', $expiration)
		        ->delete('captcha');


		$data = array(
		        'captcha_time'  => $cap['time'],
		        'ip_address'    => $ci->input->ip_address(),
		        'word'          => $cap['word']
		);

		$query = $ci->db->insert_string('captcha', $data);
		$ci->db->query($query);


		return $cap;
	}
}

if(!function_exists('display_block_element')) {
	function display_block_element() {
		$ci =& get_instance();
		$ci->load->database();
	    $result = $ci->db->query("SELECT * FROM `page_block_element` GROUP BY `group_name` ")->result();
	    $childs = $ci->db->query("SELECT * FROM `page_block_element`")->result();
	    $child_list = [];

	    foreach ($childs as $row) {
	    	$child_list[$row->group_name][] = $row;
	    }

	    $ret = null;

	    foreach ($result as $row) {
	    	$ret .= '<li><a href="#">'.ucwords($row->group_name).'</a>';
	    	if (isset($child_list[$row->group_name])) {
	    		$ret .= '<ul>';
	    		foreach ($child_list[$row->group_name] as $child) {
	    			$ret .= '<li class="block-item" data-src="'.$child->content.'" data-block-name="'.$child->block_name.'">
				                <div class="nav-content-wrapper noselect">
				                  <i class="fa fa-gear"></i>
				                  <div class="tool-nav delete">
				                    <i class="fa fa-trash"></i> <span class="info-nav">Delete</span>
				                  </div>
				                  <div class="tool-nav source">
				                    <i class="fa fa-code"></i> <span class="info-nav">Source</span>
				                  </div>
				                  <div class="tool-nav copy">
				                    <i class="fa fa-copy"></i> <span class="info-nav">Copy</span>
				                  </div>
				                  <div class="tool-nav handle">
				                    <i class="fa fa-arrows"></i> <span class="info-nav">Move</span>
				                  </div>
				                </div>
				              <img src="'.BASE_ASSET.'img/header10.png" data-src="aadas/asdasd.html" class="preview-only">
				              <div id="element'.$child->id.'" class="block-content"><div class="edit"></div></div>
				            </li>';
	    		}

	    		$ret .= '</ul>';
	    	}
	    	$ret .= '</li>';
	    }
	    return $ret;
	}
}

if(!function_exists('get_extensions')) {
	function get_extensions($type = false) {
		$ci =& get_instance();
		$ci->load->helper('directory');

		$ext_paths[] = FCPATH . 'cc-content/extensions/';

		foreach (Modules::$locations as $path => $dir) {
			$path_items = directory_map($path, 3); 
			foreach ($path_items as $path_item => $sub_path_item) {
				$check = $path . $path_item . '/extensions/';
				if (is_dir($check)) {
					$ext_paths[] = $check;
				}
			}
		}

		$list_extension = [];

		foreach ($ext_paths as $ext_path) {
			$dir = directory_map($ext_path, 2);

			foreach ($dir as $dirname => $childs) {
				if (is_file($ext_path . $dirname . '/ext.json')) {
					$ext_info = file_get_contents($ext_path . $dirname . '/ext.json');
					$ext_info_array = json_decode($ext_info);
					$ext_info_array->path = $ext_path . $dirname;
					$ext_info_array->dirname = $dirname;
					$list_extension[$ext_info_array->type][] = $ext_info_array;
				}
			}
		}

		if ($type !== false) {
			if (isset($list_extension[$type])) {
				return $list_extension[$type];
			}
		} else {
			return $list_extension;
		}

		return false;
	}
}

if(!function_exists('get_installed_extension')) {
	function get_installed_extension() {
		$ci =& get_instance();
		$ci->load->library('cc_extension');
		$extensions = $ci->cc_extension->getExtensions();
		$actived = [];
		foreach ($extensions as $extension) {
			if (is_dir($extension->item->path)) {
				$actived[] = $extension->item->regid;
			}
		}

		return $actived;
	}
}


if(!function_exists('get_page_element')) {
	function get_page_element($group = false) {
		$ci =& get_instance();

		$ci->cc_page_element->get_page_element();
	}
}

if(!function_exists('load_extensions')) {
	function load_extensions() {

		$ci =& get_instance();
		$ci->load->helper('directory');
		$ci->load->library('cc_extension');

		$list_extensions = get_extensions();
		if (!is_array($list_extensions)) {
			return false;
		}

		$ext_load = null;
		$cc_core = get_instance();
		$current_uri = $ci->uri->uri_string;

		foreach ($list_extensions as $type => $extensions) {
			foreach ($extensions as $ext) {
				if (isset($ext->loader)) {
					if (isset($ext->routes)) {
						foreach ($ext->routes as $route) {


							// Convert wildcards to RegEx
							$route = str_replace(array(':any', ':num'), array('[^/]+', '[0-9]+'), $route);

							if (preg_match('#^'.$route.'$#', $current_uri, $matches)) {
								foreach ($ext->loader as $filename) {
									if (is_file($ext->path.$filename)) {
										if ($ci->input->method()) {
											$ccExtension = new Cc_extension_item($ext);
											include  $ext->path.$filename;
										}
									}
								}
							}

						}
					} else {
						foreach ($ext->loader as $filename) {
							if (is_file($ext->path.$filename)) {
								if (file_exists($ext->path . 'actived')) {
									debug('loaded'.$ext->path.$filename); 

									if ($ci->input->method() == 'get') {
										$ccExtension = new Cc_extension_item($ext);
										include  $ext->path.$filename;
									} else {
										$ccExtension = new Cc_extension_item($ext);
										ob_start();
										include  $ext->path.$filename;
										$buffer = ob_get_contents();
										ob_end_clean();
									}
								}
							} else {
							debug('not loaded'.$ext->path.$filename); 

							}
						}
					}
				}
			}
		}
		return false;
	}
}

if(!function_exists('url_extension')) {
	function url_extension($ext = null) {
		return BASE_URL . 'cc-content/extensions/' . $ext;
	}
}

if(!function_exists('get_option')) {
	function get_option($option_name = null, $default = null) {
		$ci =& get_instance();
		$ci->load->library('cc_app');
		return $ci->cc_app->getOption($option_name, $default);
	}
}

if(!function_exists('add_option')) {
	function add_option($option_name = null, $option_value = null) {
		$ci =& get_instance();
		$ci->load->library('cc_app');
		return $ci->cc_app->addOption($option_name, $option_value);
	}
}

if(!function_exists('set_option')) {
	function set_option($option_name = null, $option_value = null) {
		$ci =& get_instance();
		return $ci->cc_app->setOption($option_name, $option_value);
	}
}

if(!function_exists('delete_option')) {
	function delete_option($option_name = null) {
		$ci =& get_instance();
		return $ci->cc_app->deleteOption($option_name);
	}
}

if(!function_exists('option_exists')) {
	function option_exists($option_name = null) {
		$ci =& get_instance();
		return $ci->cc_app->optionExists($option_name);
	}
}

if(!function_exists('theme_url')) {
	function theme_url($url_additional = null) {
		$ci =& get_instance();
        $active_theme = get_option('active_theme', 'cicool');

        return BASE_URL . 'cc-content/themes/' . $active_theme . '/' . $url_additional;
	}
}

if(!function_exists('theme_asset')) {
	function theme_asset() {
        return theme_url('asset/');
	}
}


if(!function_exists('site_name')) {
	function site_name() {
        return get_option('site_name');
	}
}

if(!function_exists('installation_complete')) {
	function installation_complete() {
		return is_file(FCPATH . '/application/config/site.php');
	}
}

if(!function_exists('get_menu')) {
	function get_menu($menu_type = null) {
		$ci =& get_instance();
		$ci->load->database();
		$ci->load->model('menu/model_menu');

		if(is_numeric($menu_type)) {
			$menu_type_id = $menu_type;
		} 
		else {
			$menu_type_id = $ci->model_menu->get_id_menu_type_by_flag($menu_type);
		}


		$menus = $ci->db
			->where(['menu_type_id' =>  $menu_type_id])
			->order_by('sort', 'ASC')
			->get('menu')
			->result();

		$menu_parents = $ci->db
			->where( ['menu_type_id' => $menu_type_id, 'parent' => 0])
			->order_by('sort', 'ASC')
			->get('menu')
			->result();
		

		$new = array();
		foreach ($menus as $a){
		    $new[$a->parent][] = $a;
		}

		$news = array();
		$menus_tree = array();
		foreach ($menus as $a){
		    $news[$a->parent][] = $a;
		}

		foreach ($menu_parents as $new) {
			$menus_tree = array_merge($menus_tree, create_tree($news, array($new)));
		}
		return $menus_tree;
	}
}


if(!function_exists('create_tree')) {
	function create_tree(&$list, $parent) {

	    $tree = array();
	    foreach ($parent as $k=>$l){
	        if(isset($list[$l->id])){

	            $l->children = create_tree($list, $list[$l->id]);
	        }
	        $tree[] = $l;
	    } 
	    return $tree;
	}
}

if(!function_exists('get_header')) {
	function get_header() {
		$ci =& get_instance();
		return $ci->cc_app->getHeader();
	}
}

if(!function_exists('get_footer')) {
	function get_footer() {
		$ci =& get_instance();
		return $ci->cc_app->getFooter();
	}
}

if(!function_exists('get_navigation')) {
	function get_navigation() {
		$ci =& get_instance();
		return $ci->cc_app->getNavigation();
	}
}

if(!function_exists('get_view_component')) {
	function get_view_component($view = null, $data = []) {
		$ci =& get_instance();
        return $ci->template->build($view, $data, true);
	}
}

if(!function_exists('generate_key')) {
	function generate_key($length = 40) {
		$ci =& get_instance();
        $salt = base_convert(bin2hex($ci->security->get_random_bytes(64)), 16, 36);
        if ($salt === FALSE)
        {
            $salt = hash('sha256', time() . mt_rand());
        }
        $ci->load->config('config');

        $new_key = substr($salt, 0, $length);
        return $new_key;
	}
}

if(!function_exists('get_table_not_allowed_for_builder')) {
	function get_table_not_allowed_for_builder() {
		return [
			'aauth_group_to_group',
			'aauth_groups',
			'aauth_login_attempts',
			'aauth_perm_to_group',
			'aauth_perm_to_user',
			'aauth_perms',
			'aauth_pms',
			'aauth_user',
			'aauth_user_to_group',
			'aauth_user_variables',
			'aauth_users',
			'captcha',
			'cc_options',
			'cc_session',
			'crud',
			'crud_custom_option',
			'crud_field',
			'crud_field_validation',
			'crud_input_type',
			'crud_input_validation',
			'form',
			'form_custom_attribute',
			'form_custom_option',
			'form_field',
			'form_field_validation',
			'keys',
			'menu',
			'menu_icon',
			'menu_type',
			'migrations',
			'page',
			'page_block_element',
			'rest',
			'rest_field',
			'rest_field_validation',
			'rest_input_type',
			'cc_log',
			'cc_block_client',
			'cc_block',
			'cc_visitor'
		];
	}
}

if(!function_exists('app')) {
	function app() {
		return get_instance();
	}
}

if (!function_exists('getallheaders'))
{
    function getallheaders()
    {
           $headers = '';
       foreach ($_SERVER as $name => $value)
       {
           if (substr($name, 0, 5) == 'HTTP_')
           {
               $headers[str_replace(' ', '-', ucwords(strtolower(str_replace('_', ' ', substr($name, 5)))))] = $value;
           }
       }
       return $headers;
    }
} 

if (!function_exists('cclang'))
{
    function cclang($langkey = null, $params = [])
    {
    	if (!is_array($params)) {
    		$params = [$params];
    	}

        $lang = lang($langkey);

        $idx = 1;
        foreach ($params as $value) {
        	$lang = str_replace('$'.$idx++, $value, $lang);
        }

        $lang = preg_replace('/\$([0-9])/', '', $lang);

        if (!$lang) {
        	return ucwords($langkey);
        }

        return $lang;
    }
} 

if (!function_exists('get_langs'))
{
    function get_langs()
    {
    	return [
    		[
    			'folder_name' => 'english',
    			'name' => 'English',
    			'initial_name' => 'gb',
    			'icon_name' => 'flag-icon-gb',
    		],
    		[
    			'folder_name' => 'indonesian',
    			'name' => 'Indonesian',
    			'initial_name' => 'id',
    			'icon_name' => 'flag-icon-id',
    		],
    		[
    			'folder_name' => 'italian',
    			'name' => 'Italian',
    			'initial_name' => 'it',
    			'icon_name' => 'flag-icon-it',
    		],
    		[
    			'folder_name' => 'arabic',
    			'name' => 'Arabic',
    			'initial_name' => 'ar',
    			'icon_name' => 'flag-icon-sa',
    		],
    		[
    			'folder_name' => 'portuguese-brazilian',
    			'name' => 'Brazil',
    			'initial_name' => 'br',
    			'icon_name' => 'flag-icon-br',
    		],
    		[
    			'folder_name' => 'german',
    			'name' => 'Germany',
    			'initial_name' => 'de',
    			'icon_name' => 'flag-icon-de',
    		],
    		[
    			'folder_name' => 'french',
    			'name' => 'France',
    			'initial_name' => 'fr',
    			'icon_name' => 'flag-icon-fr',
    		],
    		[
    			'folder_name' => 'spanish',
    			'name' => 'Spain',
    			'initial_name' => 'es',
    			'icon_name' => 'flag-icon-es',
    		],
    		[
    			'folder_name' => 'russian',
    			'name' => 'Russia',
    			'initial_name' => 'ru',
    			'icon_name' => 'flag-icon-ru',
    		],
    		[
    			'folder_name' => 'japanese',
    			'name' => 'Japan',
    			'initial_name' => 'ja',
    			'icon_name' => 'flag-icon-jp',
    		],
    		[
    			'folder_name' => 'traditional-chinese',
    			'name' => 'Chinese',
    			'initial_name' => 'zh-TW',
    			'icon_name' => 'flag-icon-cn',
    		],
    		[
    			'folder_name' => 'turkish',
    			'name' => 'Turkey',
    			'initial_name' => 'tr',
    			'icon_name' => 'flag-icon-tr',
    		],
    		[
    			'folder_name' => 'dutch',
    			'name' => 'Netherland',
    			'initial_name' => 'nl',
    			'icon_name' => 'flag-icon-nl',
    		],
    	];
    }
} 


if (!function_exists('get_current_lang'))
{
    function get_current_lang()
    {
    	$ci =& get_instance();
    	return get_cookie('language') ? get_cookie('language') : $ci->config->item('language');
    }
} 

if (!function_exists('get_current_initial_lang'))
{
    function get_current_initial_lang()
    {
    	$current_lang = get_current_lang();

    	foreach (get_langs() as $lang) {
    		if ($current_lang == $lang['folder_name']) {
    			return $lang['icon_name'];
    		}
    	}
    }
} 



if (!function_exists('get_geolocation')) {
    
    function get_geolocation($ip) {
		/*$details = json_decode(file_get_contents("http://ipinfo.io/{$ip}"));

		if (isset($details->country)) {
			return strtolower($details->country);
		}*/

		return 'gb';
    }
}


if (!function_exists('get_lang_by_ip')) {
    
    function get_lang_by_ip($ip) {
    	$location = get_geolocation($ip);

    	foreach (get_langs() as $key) {
    		if ($key['initial_name'] == $location) {
    			return $key['folder_name'];
    		}
    	}

    	return 'english';
    }
}


if (!function_exists('debug')) {
    
    function debug($vars = null) {
    	return get_instance()->console->debug($vars);
    }
}


if (!function_exists('cicool')) {
    function cicool() {
    	app()->load->library('cc_app');
    	return app()->cc_app->initialize();
    }
}


if (!function_exists('webPageUrl')) {
    function webPageUrl($page, $params = []) {
    	$params = array_merge(['page' => $page], $params);
    	return site_url('administrator/web-page?'.http_build_query($params));
    }
}

if (!function_exists('recurse_copy')) {
	function recurse_copy($src,$dst) { 
	    $dir = opendir($src); 
	    @mkdir($dst); 
	    while(false !== ( $file = readdir($dir)) ) { 
	        if (( $file != '.' ) && ( $file != '..' )) { 
	            if ( is_dir($src . '/' . $file) ) { 
	                recurse_copy($src . '/' . $file,$dst . '/' . $file); 
	            } 
	            else { 
	                copy($src . '/' . $file,$dst . '/' . $file); 
	            } 
	        } 
	    } 
	    closedir($dir); 
	} 
}

if (!function_exists('create_childern')) {

	function create_childern($childern, $parent, $tree) {
	   foreach($childern as $child): 
	   	?>
	    <option <?= $child->id == $parent? 'selected="selected"' : ''; ?> value="<?= $child->id; ?>"><?= str_repeat('----', $tree) ?>   <?= ucwords($child->label); ?></option>
	    <?php if (isset($child->children) and count($child->children)): 
	    $tree++;
	    ?>
	    <?php create_childern($child->children, $parent, $tree); ?>
	    <?php endif ?>
	    <?php endforeach;  
	} 
}

if (!function_exists('extendsObject')) {
	function extendsObject($obj = []) {
		return $obj;
	}
}


if(!function_exists('get_all_blog')) {
	function get_all_blog() {
		return db_get_all_data('blog', ['status' => 'publish']);
	}
}

if(!function_exists('db_get_all_data_join')) {
	function db_get_all_data_join($table_name = null, $where = false, $join, $query_join) {
		$ci =& get_instance();
		if($join){
			$ci->db->join($join , $query_join, 'LEFT');
		}
		if ($where) {
			$ci->db->where($where);
		}
	  	$query = $ci->db->get($table_name);

	    return $query->result();
	}
}

if(!function_exists('get_all_siswa_aktif_sd')) {
	function get_all_siswa_aktif_sd() {
		return db_get_all_data_join('siswa_sd_aktif', ['is_active' => '1'],'kelas_sd','kelas_sd.id_kelas_sd = siswa_sd_aktif.id_kelas');
	}
}

if(!function_exists('get_all_siswa_aktif_smp')) {
	function get_all_siswa_aktif_smp() {
		return db_get_all_data_join('siswa_smp_aktif', ['is_active' => '1'],'kelas_smp','kelas_smp.id_kelas_smp = siswa_smp_aktif.id_kelas');
	}
}

if(!function_exists('get_all_siswa_aktif_sma')) {
	function get_all_siswa_aktif_sma() {
		return db_get_all_data_join('siswa_sma_aktif', ['is_active' => '1'],'kelas_sma','kelas_sma.id_kelas_sma = siswa_sma_aktif.id_kelas');
	}
}

if(!function_exists('get_all_siswa_aktif_ft')) {
	function get_all_siswa_aktif_ft() {
		return db_get_all_data_join('siswa_ft_aktif', ['is_active' => '1'],'kelas_ft','kelas_ft.id_kelas_ft = siswa_ft_aktif.id_kelas');
	}
}

if(!function_exists('parse_nav_url')) {
	function parse_nav_url($url) {
		return str_replace([
			'{admin_url}'
		], [
			ADMIN_NAMESPACE_URL
		], $url);
	}
}



if (!function_exists('admin_url')) {
    function admin_url($url = null) {
    	return base_url(ADMIN_NAMESPACE_URL .'/'. $url);
    }
}



if(!function_exists('currency_format')) {
	function currency_format($number = '') {
		$thausand_separator = get_option('ecommerce_thausand_separator', '.');
		$decimal_separator = get_option('ecommerce_decimal_separator', ',');
		$decimal_length = get_option('ecommerce_decimal_length', 0);
		$text = 'IDR '.number_format($number, $decimal_length, $decimal_separator,$thausand_separator);

		return $text;
	}
}

if(!function_exists('get_theme_list')) {
	function get_theme_list() {
		$result = directory_map('cc-content/themes', 1);
		$result = array_map(function($item){
			return str_replace(DIRECTORY_SEPARATOR, '', $item);
		}, $result);
		return $result;
	}
}


if(!function_exists('get_message')) {
	function get_message($id) {
		app()->load->model('model_message');
		return app()->model_message->find($id);
	}
}

if(!function_exists('now')) {
	function now() {
		return date('Y-m-d H:i:s');
	}
}

if(!function_exists('now_utc')) {
	function now_utc() {
        date_default_timezone_set('UTC');

		return date('Y-m-d H:i:s');
	}
}


if(!function_exists('join_multi_select')) {
	function join_multi_select($values = null, 
		$relation_table = null, 
		$relation_value = null, 
		$relation_label = null) {

		if ($values) {
			$result = app()->db
				->select($relation_label)
			    ->where_in($relation_value, explode(',', $values))
			    ->get($relation_table)->result();
		    $labels = [];
		    foreach ($result as $row) {
		    	$labels[] = $row->{$relation_label};
		    }
		    return implode(',', $labels);
		}
		return '-';	
	}
}


if(!function_exists('is_dir_empty')) {
	function is_dir_empty($dir) {
	  if (!is_readable($dir)) return true; 
	  return (count(scandir($dir)) == 2);
	}
}


if(!function_exists('get_user_first_group')) {
	function get_user_first_group($user_id = null) {
		app()->load->library('aauth');
		foreach (app()->aauth->get_user_groups($user_id) as $row) {
			if (strtolower($row->name) != 'default') {
				return $row;
			}
		} 

		return false;
	}
}

if(!function_exists('get_terminal')) {
	function get_terminal($id = null) {
		$id-=1;
		$array=array("Teller","ATM","IB","SMSB","CMS","EDC","RIGS","OTHER","API");

		return $array[$id];
	}
}

if(!function_exists('get_bulan')) {
	function get_bulan($id = null) {
		$id-=1;
		$array=array("Januari","Februari","Maret","April","Mei","Juni","Juli","Agustus","September","Oktober","November","Desember");

		return $array[$id];
	}
}

if(!function_exists('get_bulan2')) {
	function get_bulan2($id = null) {
		$id-=1;
		$array=array("januari","februari","maret","april","mei","juni","juli","agustus","september","oktober","november","desember");

		return $array[$id];
	}
}

if(!function_exists('get_status_kpi')) {
	function get_status_kpi($id = null) {
		$array=array(0=>"Menunggu Persetujuan",1=>"Disetujui",2=>"Ditolak");

		return $array[$id];
	}
}

if(!function_exists('get_status_anggaran')) {
	function get_status_anggaran($id = null) {
		$array=array(0=>"Belum Proses",1=>"Sudah Proses",2=>"Selesai");

		return $array[$id];
	}
}

if(!function_exists('get_day')) {
	function get_day($id = null) {
		$array=array(0=>"minggu",1=>"senin",2=>"selasa",3=>"rabu",4=>"kamis",5=>"jumat",6=>"sabtu");

		return $array[$id];
	}
}

if(!function_exists('status_lulus')) {
	function status_lulus($id = null) {
		$array=array('Menunggu Konfirmasi'=>1,"Lulus"=>2,"Tidak Lulus"=>3,"Cadangan"=>4);

		return $array[$id];
	}
}

if(!function_exists('is_mutasi')) {
	function is_mutasi($id = null) {
		$array=array('TIDAK'=>2,"IYA"=>0);

		return $array[$id];
	}
}

if(!function_exists('ppsbb')) {
	function ppsbb($id = null) {
		$array=array('TIDAK'=>2,"IYA"=>1);

		return $array[$id];
	}
}

if(!function_exists('is_ppsbb')) {
	function is_ppsbb($id = null) {
		$array=array(2=>'TIDAK',1=>"IYA");

		return $array[$id];
	}
}

if(!function_exists('jenis_ppsbb')) {
	function jenis_ppsbb($id = null) {
		$array=array(1=>'AKADEMIK',2=>"NON AKADEMIK",0=>"NON PPSBB");

		return $array[$id];
	}
}

if(!function_exists('jenis_ppsbb_id')) {
	function jenis_ppsbb_id($id = null) {
		$array=array('AKADEMIK'=>1,"NON AKADEMIK"=>2,"NON PPSBB"=>0);

		return $array[$id];
	}
}

if(!function_exists('is_approve_status')) {
	function is_approve_status($q) {
		if($q=="disetujui"){
			$q=1;
		}elseif($q=="ditolak"){
			$q=2;
		}else{
			$q=0;
		}
		return $q;
	}
}

if(!function_exists('approve_status')) {
	function approve_status($id) {
		$array=array(1=>'Disetujui',2=>"Ditolak",0=>"Menunggu Persetujuan");

		return $array[$id];
	}
}

if(!function_exists('get_api_key')) {
	function get_api_key() {
		$token='708B6E99028D8E71E7A7B0BDCAA88E70';

		return $token;
	}
}

if(!function_exists('tingkatan_romawi')) {
	function tingkatan_romawi($data, $tingkat ) {
		if(strtolower($tingkat) == 'smp'){
			if($data == 1){
				$data = "VII";
			}else if($data == 1){
				$data = "VIII";
			}else if($data == 1){
				$data = "IX";
			}
		}else if(strtolower($tingkat) == 'sma'){
			if($data == 1){
				$data = "X";
			}else if($data == 1){
				$data = "XI";
			}else if($data == 1){
				$data = "XII";
			}
		}
		return $data;
	}
}

if(!function_exists('cek')) {
	function cek($data, $die = false) {
		echo "<pre>";
		print_r($data);
		echo "</pre>";
		if ($die) {
			die;
		}
	}
}
/**
 * Validasi usia terhadap rentang usia_min/usia_max tingkatan KB/TK.
 * Pendaftaran siswa baru selalu untuk TAHUN AJARAN MENDATANG, bukan TA berjalan:
 * usia dihitung +1 tahun dari usia hari ini (setara usia tahun-penuh pada tanggal
 * yang sama setahun kemudian). Contoh: lahir 2023-09-01, hari ini 2026-10-26
 * (usia kalender 3) -> usia setahun berjalan 4 -> lolos tingkatan K1 (4-5).
 * Sumber logika: Siswa_kb::_cek_usia (modul admin) — dipakai bersama endpoint publik PSB KB/TK.
 * Return TRUE bila lolos.
 */
if (!function_exists('psb_cek_usia')) {
	function psb_cek_usia($tgl_lahir, $usia_min, $usia_max)
	{
		if (empty($tgl_lahir)) {
			return false;
		}
		//usia relative ke TA mendatang (tahun depan), bukan kalender berjalan
		$usia = (date('Y') + 1) - date('Y', strtotime($tgl_lahir));
		if (date('md', strtotime($tgl_lahir)) > date('md')) {
			$usia = $usia - 1;
		}
		if ($usia_min !== null && $usia_min !== '' && $usia < (int) $usia_min) {
			return false;
		}
		if ($usia_max !== null && $usia_max !== '' && $usia > (int) $usia_max) {
			return false;
		}
		return true;
	}
}

/**
 * Resolusi baris biaya_pendaftaran untuk sebuah tingkatan.
 * Aturan: bila tingkatan punya id_biaya_pendaftaran -> pakai baris itu;
 * bila NULL/kosong -> fallback ke baris jenjang (jenjang = 'KB'/'TK'/'SD').
 * Return row object atau NULL.
 */
if (!function_exists('psb_resolve_biaya')) {
	function psb_resolve_biaya($tingkatan_row, $jenjang)
	{
		$ci =& get_instance();
		if (!empty($tingkatan_row) && !empty($tingkatan_row->id_biaya_pendaftaran)) {
			$row = $ci->mymodel->getbywhere("biaya_pendaftaran", "id_biaya_pendaftaran", (int) $tingkatan_row->id_biaya_pendaftaran, "row");
			if (!empty($row)) {
				return $row;
			}
		}
		return $ci->mymodel->getbywhere("biaya_pendaftaran", "jenjang", $jenjang, "row");
	}
}

/**
 * Resolusi cutoff tanggal lahir: baris pengaturan_tanggal_lahir dengan
 * id_tingkatan dicari dulu (cutoff khusus tingkatan), bila tidak ada
 * fallback ke baris jenjang (jenjang = 'kb'/'tk'/'sd'/'ft', lowercase).
 * Return row object atau NULL.
 */
if (!function_exists('psb_resolve_cutoff')) {
	function psb_resolve_cutoff($jenjang, $id_tingkatan)
	{
		$ci =& get_instance();
		if (!empty($id_tingkatan)) {
			$row = $ci->mymodel->withquery("select * from pengaturan_tanggal_lahir where jenjang = '" . $ci->db->escape_str($jenjang) . "' and id_tingkatan = '" . (int) $id_tingkatan . "'", "row");
			if (!empty($row)) {
				return $row;
			}
		}
		return $ci->mymodel->getbywhere("pengaturan_tanggal_lahir", "jenjang", $jenjang, "row");
	}
}

/**
 * Cek & alokasi kuota slot diskon pendaftaran (tabel kuota_diskon_psb).
 * Dipakai endpoint pendaftaran SD: bila ada kuota TA aktif dengan sisa slot
 * -> berhak diskon 10% (external) dan slot dialokasikan (terpakai +1);
 * return id_kuota yang dialokasikan, atau NULL bila kuota tidak ada/habis.
 *
 * Catatan: pemanggil wajib memanggil dalam transaksi DB agar increment
 * terpakai atomic terhadap pendaftaran lain; alokasi di-commit bersama insert siswa.
 */
if (!function_exists('psb_ambil_slot_kuota_diskon')) {
	function psb_ambil_slot_kuota_diskon($jenjang, $id_tahun_ajaran, $label_tahun_ajaran = '')
	{
		$ci =& get_instance();
		$where_ta = "";
		if (!empty($id_tahun_ajaran)) {
			$where_ta = "id_tahun_ajaran = '" . (int) $id_tahun_ajaran . "'";
		} else {
			$where_ta = "(id_tahun_ajaran is null or id_tahun_ajaran = 0) and label_tahun_ajaran = '" . $ci->db->escape_str($label_tahun_ajaran) . "'";
		}
		$row = $ci->mymodel->withquery("select * from kuota_diskon_psb where jenjang = '" . $ci->db->escape_str($jenjang) . "' and " . $where_ta . " order by id_kuota_diskon_psb ASC limit 1", "row");
		if (empty($row) || (int) $row->terpakai >= (int) $row->total_slot) {
			return null;
		}
		$ci->db->query("update kuota_diskon_psb set terpakai = terpakai + 1 where id_kuota_diskon_psb = '" . (int) $row->id_kuota_diskon_psb . "' and terpakai < total_slot");
		if ($ci->db->affected_rows() < 1) {
			return null; // kalah race -> tanpa slot
		}
		return (int) $row->id_kuota_diskon_psb;
	}
}

/**
 * Deteksi siswa internal JACOS: baris list sekolah is_internal = 1.
 * $tipe: 'kb'|'tk'|'sd' memilih tabel list (list_sekolah_kb/tk/sd).
 * Return TRUE bila sekolah asal teridentifikasi JACOS.
 */
if (!function_exists('psb_is_internal_sekolah')) {
	function psb_is_internal_sekolah($tipe, $id_sekolah)
	{
		if (empty($id_sekolah)) {
			return false;
		}
		$tabel = array('kb' => 'list_sekolah_kb', 'tk' => 'list_sekolah_tk', 'sd' => 'list_sekolah_sd');
		if (!isset($tabel[$tipe])) {
			return false;
		}
		$ci =& get_instance();
		$pk = array('kb' => 'id_list_sekolah_kb', 'tk' => 'id_list_sekolah_tk', 'sd' => 'id_list_sekolah_sd');
		$row = $ci->mymodel->getbywhere($tabel[$tipe], $pk[$tipe], (int) $id_sekolah, "row");
		return (!empty($row) && !empty($row->is_internal));
	}
}

/**
 * Ambil value pengaturan_akun untuk kredensial device face recognition
 * (face_device_username / face_device_password).
 * Device belum ada → default kosong string.
 */
if (!function_exists('face_device_setting')) {
	function face_device_setting($name)
	{
		$ci =& get_instance();
		$row = $ci->db->get_where('pengaturan_akun', array('name_setting' => $name))->row();
		return (!empty($row) && isset($row->value)) ? $row->value : '';
	}
}

/**
 * ============================================================================
 * DISKON SPP (bayar >= 1 tahun ajaran / >= 12 bulan digabung 1 VA)
 * Tabel: pengaturan_diskon_spp (setting) & transaksi_spp_diskon (log).
 * transaksi_spp.total_diskon = nominal potongan yang melekat per baris.
 * ============================================================================
 */

/**
 * Resolve setting diskon: barisjenjang + id_tingkatan spesifik dicari dulu,
 * bila tidak ada fallback ke barisjenjang dengan id_tingkatan NULL (= semua
 * tingkatan). Hanya baris aktif = 1.
 * Return row object atau NULL.
 */
if (!function_exists('spp_diskon_setting')) {
	function spp_diskon_setting($jenjang, $id_tingkatan)
	{
		$ci =& get_instance();
		if (!empty($id_tingkatan)) {
			$row = $ci->mymodel->withquery("select * from pengaturan_diskon_spp where jenjang = '" . $ci->db->escape_str($jenjang) . "' and id_tingkatan = '" . (int) $id_tingkatan . "' and aktif = 1 order by id_setting asc limit 1", "row");
			if (!empty($row)) {
				return $row;
			}
		}
		return $ci->mymodel->withquery("select * from pengaturan_diskon_spp where jenjang = '" . $ci->db->escape_str($jenjang) . "' and id_tingkatan is null and aktif = 1 order by id_setting asc limit 1", "row");
	}
}

/**
 * Hitung nominal diskon SPP dari setting aktif.
 * $setting_row : row pengaturan_diskon_spp (atau NULL).
 * $total_biaya : jumlah gabungan nominal tagihan (sebelum diskon).
 * Return integer nominal potongan rupiah, 0 bila tidak memenuhi syarat
 * (setting NULL / jumlah bulan < min_pembayaran / persen <= 0).
 * Nominal persis (tanpa pembulatan) — pembayaran via VA bank.
 */
if (!function_exists('spp_diskon_hitung')) {
	function spp_diskon_hitung($setting_row, $jumlah_bulan, $total_biaya)
	{
		if (empty($setting_row) || empty($total_biaya)) {
			return 0;
		}
		if ((int) $jumlah_bulan < (int) $setting_row->min_pembayaran) {
			return 0;
		}
		$persen = (float) $setting_row->persen_diskon;
		if ($persen <= 0) {
			return 0;
		}
		$nominal = floor((float) $total_biaya * $persen / 100);
		return (int) $nominal;
	}
}

/**
 * Distribusi nominal diskon ke baris-baris transaksi secara proporsional
 * (porsi per baris = biaya baris / total, dibulatkan ke bawah ke rupiah utuh),
 * sisa pembagian diserap baris dengan nominal terbesar (total tetap pas nominal_total).
 * $rows : array row transaksi_spp (harus ada ->id_transaksi & ->total_biaya).
 * $nominal_total : total diskon yang dibagi.
 * Return array ber-index id_transaksi => nominal diskon baris tersebut.
 */
if (!function_exists('spp_diskon_distribusi')) {
	function spp_diskon_distribusi($rows, $nominal_total)
	{
		$hasil = array();
		if (empty($rows) || (int) $nominal_total <= 0) {
			return $hasil;
		}
		$total_biaya = 0;
		foreach ($rows as $r) {
			$total_biaya += (int) $r->total_biaya;
		}
		if ($total_biaya <= 0) {
			return $hasil;
		}
		$id_terbesar = null;
		$biaya_terbesar = -1;
		$terpakai = 0;
		foreach ($rows as $r) {
			$diskon = floor((int) $r->total_biaya * (int) $nominal_total / $total_biaya);
			$hasil[$r->id_transaksi] = (int) $diskon;
			$terpakai += (int) $diskon;
			if ((int) $r->total_biaya > $biaya_terbesar) {
				$biaya_terbesar = (int) $r->total_biaya;
				$id_terbesar = $r->id_transaksi;
			}
		}
		// sisa pembagian -> serap baris terbesar (dijamin pas & tidak melebihi biaya baris bila persen < 100%)
		$hasil[$id_terbesar] = $hasil[$id_terbesar] + ((int) $nominal_total - $terpakai);
		return $hasil;
	}
}

/**
 * Catat pemberian diskon (insert transaksi_spp_diskon).
 * 1 log row per baris transaksi_spp (unique id_transaksi).
 * $setting_row : row pengaturan_diskon_spp pilihan (boleh NULL bila tanpa diskon).
 * $rows        : array row transaksi_spp SUDAH dengan total_biaya baru & total_diskon terisi.
 * $jumlah_bulan: jumlah baris/bulan tagihan digabung.
 * $sumber      : 'apps' | 'admin'.
 * Return array id_diskon baru per id_transaksi, atau array() bila tanpa diskon / gagal.
 */
if (!function_exists('spp_diskon_catat')) {
	function spp_diskon_catat($setting_row, $rows, $jumlah_bulan, $sumber = 'apps')
	{
		$hasil = array();
		if (empty($setting_row) || empty($rows)) {
			return $hasil;
		}
		$ci =& get_instance();
		$nominal_diskon_total = 0;
		foreach ($rows as $r) {
			if (empty($r->total_diskon) || (int) $r->total_diskon <= 0) {
				continue;
			}
			$nominal_awal = (int) $r->total_biaya + (int) $r->total_diskon;
			$ci->db->query("insert into transaksi_spp_diskon (id_transaksi, id_setting, id_siswa_aktif, jenjang, id_tingkatan, id_tahun_ajaran, jenis_diskon, persen_diskon, nominal_diskon, nominal_awal, jumlah_bulan, sumber) values ('" . (int) $r->id_transaksi . "', '" . (int) $setting_row->id_setting . "', '" . (int) $r->id_siswa_aktif . "', '" . $ci->db->escape_str($r->jenjang) . "', " . (!empty($r->id_tingkatan) ? "'" . (int) $r->id_tingkatan . "'" : "null") . ", '" . (int) $r->id_tahun_ajaran . "', 'spp_bayar_1_tahun', '" . (float) $setting_row->persen_diskon . "', '" . (int) $r->total_diskon . "', '" . (int) $nominal_awal . "', '" . (int) $jumlah_bulan . "', '" . $ci->db->escape_str($sumber) . "')");
			if ($ci->db->affected_rows() > 0) {
				$hasil[$r->id_transaksi] = (int) $ci->db->insert_id();
			}
			$nominal_diskon_total += (int) $r->total_diskon;
		}
		if ($nominal_diskon_total <= 0) {
			return array();
		}
		return $hasil;
	}
}

/**
 * Reset diskon satu transaksi_spp (satu kode_tagihan identik 1 log):
 * baris transaksi_spp diskonnya dikembalikan (total_biaya += total_diskon,
 * total_diskon = 0) dan log transaksi_spp_diskon dihapus.
 * $ids : array / string pisah koma id_transaksi.
 * Return Nominal potongan yang dibatalkan (untuk update agregat), atau 0.
 */
if (!function_exists('spp_diskon_reset')) {
	function spp_diskon_reset($ids)
	{
		if (empty($ids)) {
			return 0;
		}
		$ci =& get_instance();
		if (!is_array($ids)) {
			$ids = explode(',', $ids);
		}
		$in = array();
		foreach ($ids as $i) {
			$in[] = "'" . (int) $i . "'";
		}
		$in = implode(',', $in);
		if ($in === '') {
			return 0;
		}

		$ci->db->query("update transaksi_spp set total_biaya = total_biaya + total_diskon, total_diskon = 0 where id_transaksi in (" . $in . ") and total_diskon > 0");
		$ci->db->query("delete from transaksi_spp_diskon where id_transaksi in (" . $in . ")");
		return 1;
	}
}

/* =============================== BANK (VA) =============================== */

/**
 * Daftar bank aktif utk pilihan pembayaran (tabel bank, is_show = 1, urut urutan).
 * Bank dgn konfigurasi VA kosong di pengaturan_akun DISEMBUNYIKAN (keputusan user).
 * Return: array object baris bank.
 */
if (!function_exists('bank_get_aktif')) {
	function bank_get_aktif()
	{
		$ci =& get_instance();
		$bank_all = $ci->db->query("select * from bank where is_show = 1 order by urutan asc, id_bank asc")->result();
		if (empty($bank_all)) {
			return array();
		}

		//setting pengaturan_akun yang WAJIB terisi agar bank boleh dipilih.
		//bank tanpa mapping di sini = belum ada integrasi -> disembunyikan.
		//ponytail: map hard-coded; per bank baru cukup tambah 1 baris di sini.
		//ponytail: daftar kredensial WAJIB per bank, tiap kombinasi = key dgn salah satu penamaan
		//berlaku (helper lama pakai sufiks _ft, modul sandbox pakai nama polos).
		$required = array(
			'BNI' => array(
				array('bni_client_id', 'bni_secret_key', 'bni_prefix'),
				array('bni_client_id_ft', 'bni_secret_key_ft', 'bni_prefix'),
				array('bni_client_id_spp', 'bni_secret_key_spp'),
			),
			'BRI' => array(
				array('bri_client_id', 'bri_client_secret', 'bri_institution_code'),
			),
			'BSI' => array(
				array('bsi_client_id', 'bsi_secret_key', 'bsi_api_prod_url', 'bsi_prefix'),
			),
		);

		$settings = array();
		foreach ($ci->db->query("select name_setting, value from pengaturan_akun")->result() as $row) {
			$settings[$row->name_setting] = trim((string) $row->value);
		}

		$aktif = array();
		foreach ($bank_all as $bank) {
			$nama = strtoupper($bank->nama_bank);
			if (!isset($required[$nama])) {
				continue;
			}
			foreach ($required[$nama] as $keys) {
				$ok = true;
				foreach ($keys as $key) {
					if (!isset($settings[$key]) || $settings[$key] === '') {
						$ok = false;
						break;
					}
				}
				if ($ok) {
					$aktif[] = $bank;
					break;
				}
			}
		}
		return $aktif;
	}
}

/**
 * Ambil satu baris bank by nama (huruf besar-kebebasan).
 * Return object atau NULL.
 */
if (!function_exists('bank_get_by_nama')) {
	function bank_get_by_nama($nama_bank)
	{
		$ci =& get_instance();
		return $ci->db->query("select * from bank where nama_bank = '" . $ci->db->escape_str(trim($nama_bank)) . "'")->row();
	}
}

/**
 * URL logo bank utk tampilan app/web: dari tabel bank (img_bank),
 * fallback hard-code lama (logo_bni.png / logo_bri.png).
 */
if (!function_exists('bank_logo_url')) {
	function bank_logo_url($nama_bank)
	{
		$bank = bank_get_by_nama($nama_bank);
		$img = (!empty($bank->img_bank)) ? $bank->img_bank : '';
		if ($img === '') {
			$map = array('BNI' => 'logo_bni.png', 'BRI' => 'logo_bri.png', 'BSI' => 'BSI.png');
			$nama = strtoupper(trim($nama_bank));
			$img = isset($map[$nama]) ? $map[$nama] : '';
		}
		return ($img !== '') ? base_url('uploads/' . $img) : '';
	}
}
