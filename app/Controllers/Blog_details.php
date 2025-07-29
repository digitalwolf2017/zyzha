<?php

namespace App\Controllers;

class Blog_details extends BaseController
{
    public function index(): string
    {
        $meta_title = 'Zyzha - blogs details';
        $meta_keyword = '';
        $meta_description = 'Zhyzha blog deails page';
  

        $data['meta_title'] = $meta_title;
        $data['meta_keyword'] = $meta_keyword;
        $data['meta_description'] = $meta_description;
        $data['page_uri'] = service('uri')->getSegment(1);
        
        return view('blog_details',$data);
    }
}
