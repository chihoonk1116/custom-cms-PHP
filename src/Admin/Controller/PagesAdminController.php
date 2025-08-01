<?php

namespace App\Admin\Controller;

use App\Admin\Support\AuthService;
use App\Repository\PagesRepository;  

class PagesAdminController extends AbstractAdminController{

    public function __construct(
        AuthService $authService,
        private PagesRepository $pagesRepository
    ) {
        parent::__construct($authService);
    }

    public function index(){
        $pages = $this->pagesRepository->get();
        $this->render('pages/index', ['pages' => $pages]);
    }

    public function create(){

        $errors = [];

        if(!empty($_POST)){
            $title = @(string) ($_POST['title'] ?? '');
            $slug = @(string) ($_POST['slug'] ?? '');
            $content = @(string) ($_POST['content'] ?? '');

            //clean up slug
            $slug = strtolower($slug);
            $slug = str_replace(['/', ' ', '.'], ['-','-','-'], $slug);
            $slug = preg_replace('/[^a-z0-9\-]/', '', $slug);

            if(!empty($title) && !empty($slug) && !empty($content)){
                $slugExists = $this->pagesRepository->getSlugExists($slug);
                if(!$slugExists){
                    $this->pagesRepository->create($title, $slug, $content);
                    header("Location: index.php?route=admin/pages");
                    return;
                }
                else{
                    $errors[] = 'slug already exists';
                }
            }
            else{
                $errors[] = 'Not all feidls are filled..';
            }
        }
        $this->render('pages/create', []); 
    }

    public function delete(){
        $id = @(int) ($_POST['id'] ?? 0);
        if(!empty($id)){
            $this->pagesRepository->delete($id);
        }

        header("Location: index.php/route=admin/pages");
    }

    public function edit(){
        $errors = [];
        $id = @(int) ($_POST['id'] ?? 0); //extract id from params

        //extract title, content from post request
        if(!empty($_POST)){
            $title = @(string) ($_POST['title'] ?? '');
            $content = @(string) ($_POST['content'] ?? '');
            if(!empty($title) && !empty($content)){
                $this->pagesRepository->updateTitleAndContent(
                    $id,
                    $title,
                    $content
                );
                header("Location: index.php?route=admin/pages");
                return;
            }
            else{
                $errors[] = "no all fields";
            }
        }

        $page = $this->pagesRepository->fetchById($id);

        $this->render('pages/edit', [
            'page' => $page,
            'errors' => $errors
        ]);
    }
}