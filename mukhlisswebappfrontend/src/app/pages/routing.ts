import { Routes } from '@angular/router';

const Routing: Routes = [
  {
    path: 'dashboard',
    loadChildren: () => import('./dashboard/dashboard.module').then((m) => m.DashboardModule),
  },
  {
    path: 'builder',
    loadChildren: () => import('./builder/builder.module').then((m) => m.BuilderModule),
  },
  {
    path: 'crafted/pages/profile',
    loadChildren: () => import('../modules/profile/profile.module').then((m) => m.ProfileModule),
    // data: { layout: 'light-sidebar' },
  },
  {
    path: 'crafted/account',
    loadChildren: () => import('../modules/account/account.module').then((m) => m.AccountModule),
    // data: { layout: 'dark-header' },
  },
  {
    path: 'crafted/pages/wizards',
    loadChildren: () => import('../modules/wizards/wizards.module').then((m) => m.WizardsModule),
    // data: { layout: 'light-header' },
  },
  {
    path: 'crafted/widgets',
    loadChildren: () => import('../modules/widgets-examples/widgets-examples.module').then((m) => m.WidgetsExamplesModule),
    // data: { layout: 'light-header' },
  },
  {
    path: 'apps/chat',
    loadChildren: () => import('../modules/apps/chat/chat.module').then((m) => m.ChatModule),
    // data: { layout: 'light-sidebar' },
  },
  {
    path: 'apps/users',
    loadChildren: () => import('./user/user.module').then((m) => m.UserModule),
  },
  {
    path: 'apps/roles',
    loadChildren: () => import('./role/role.module').then((m) => m.RoleModule),
  },
  {
    path: 'apps/magazin',
    loadChildren: () => import('./magazin/magazin.module').then((m) => m.MagazinModule),
  },
  {
    path:'apps/magazinview/:id',
    loadChildren:()=>{ 
        console.log('Loading ViewdetailsModule...');
      return import('./magazin/viewdetails/viewdetails.module').then((m) => m.ViewdetailsModule);
    }
  },
  {
    path:'apps/category',
    loadChildren:()=>{
      return import('./category/category.module').then((m) => m.CategoryModule);
    }
  },
  {
    path: 'apps/category/add',
    loadChildren: () => import('./category/add-category/addcategory.module').then(m => m.AddCategoryModule)
  },

  {
    path: 'apps/category/edit/:id',
    loadChildren:()=> import('./category/add-category/addcategory.module').then(m => m.AddCategoryModule),
  },
// Dans votre routing principal
{
  path: 'apps/magazin/add',
  loadComponent: () => import('./magazin/addmagazin/addmagazin.component').then(m => m.AddmagazinComponent),
},
 {
  path: 'apps/client',
  loadChildren: () => import('./client/client.module').then(m => m.ClientModule)
 },

  {
    path: 'apps/permissions',
    loadChildren: () => import('./permission/permission.module').then((m) => m.PermissionModule),
  },
  {
    path: 'apps/subscriptions',
    loadChildren: () => import('./subscription/subscription.module').then((m) => m.SubscriptionModule),
  },

 

  {
    path: '',
    redirectTo: 'apps/magazin',
    pathMatch: 'full',
  },
  {
    path: '**',
    redirectTo: 'error/404',
  },
];

export { Routing };
