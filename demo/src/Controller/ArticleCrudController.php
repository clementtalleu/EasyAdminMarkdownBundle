<?php

declare(strict_types=1);

namespace ClementTalleu\EasyAdminMarkdownBundle\Demo\Controller;

use ClementTalleu\EasyAdminMarkdownBundle\Demo\Entity\Article;
use ClementTalleu\EasyAdminMarkdownBundle\Field\MarkdownEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class ArticleCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Article::class;
    }

    public function configureFields(string $pageName): iterable
    {
        yield IdField::new('id')->onlyOnIndex();
        yield TextField::new('title');
        yield MarkdownEditorField::new('content')
            ->setNumOfRows(18)
            ->setEasyMdeConfig(['placeholder' => 'Write your article in Markdown…']);
    }
}
