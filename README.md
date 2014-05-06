Axioma Admin Bundle
======================

The Bundle extends Sonata Admin Bundle and adds some new functions

Features
-------------

    - Adds Admin Dashboard with icons
    - Adds Attach form type
    - Adds Image form type
    - Adds Video form type
    - Adds Tree (nested set) choice form type
    - Adds Sortable behaviour in admin list
    - Adds AttachModel for File Attaching to entity
    - Adds Custom tabs behaviour in edit/create mode (WIP)
    - Adds Sortable column list in admin list

Installation
-------------
    1. Download AxiomaAdminBundle using composer
    2. Enable the Bundle
    3. Install assets



    - Add line to the block "require":
        "axioma/admin-bundle": "dev-master"

    - Add block "repositories" if not exists or add line to existing:
        "repositories":{
            "axioma/admin-bundle":{ "type":"git", "url":"git@lab.axioma.lv:symfony2/adminbundle.git" }
        },

    - Run composer install

    - Enable bundle in AppKernel.php:
        "new Axioma\AdminBundle\AdminBundle(),"

    - Install new assets:
        php app/console assets:publish web --symlink


Configuration
-------------
    1. Import form resources from
    2. Add admin bundle into assetic
    3. Configure sonata admin bundle to use new dashboard
    4. Enable new feautures

    # Twig Configuration
    twig:
        debug:            "%kernel.debug%"
        strict_variables: "%kernel.debug%"
        form:
            resources:
                - 'AdminBundle::form_fields.html.twig'
        globals:
            axioma: %axioma%


    assetic:
        debug:          %kernel.debug%
        use_controller: false
        bundles:        [AdminBundle]

    sonata_admin:
        templates:
            dashboard:  AdminBundle:Admin:dashboard.html.twig
            list_block: AdminBundle:Admin:item_list.html.twig

    Add     axioma_admin_extend_tabs: true to parameters.yml to enable ajax tabs
    Add     axioma_admin_extend_list: true to parameters.yml to enable custom list page

    Add     axioma.admin.enable_slug_translations: 0 to parameters.yml to disable i18n slug listener

Attach Model
-------------
    coming soon

Form types
-------------
    coming soon