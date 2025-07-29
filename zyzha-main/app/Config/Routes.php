<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/about-us', 'About_us::index');
$routes->get('/business-loan', 'Business_loan::index');
$routes->get('/emi-calculator', 'Emi_calculator::index');
$routes->get('/blogs', 'Blogs::index');
$routes->get('/blog-details', 'Blog_details::index');
$routes->get('/contact-us', 'Contact_us::index');
$routes->get('/site-under-construction', 'Site_under_construction::index');
$routes->get('/privacy-policy', 'Privacy_policy::index');
$routes->get('/terms-and-conditions', 'Terms_and_conditions::index');
$routes->get('/thankyou', 'Thankyou::index');
$routes->get('/sitemap', 'Sitemap::index');


/* blogs */ 
$routes->get('/how-to-choose-the-best-loan-provider-agency-for-your-business-needs', 'How_to_choose_the_best_loan_provider_agency_for_your_business_needs::index');
$routes->get('/a-step-by-step-guide-to-applying-for-an-instant-business-loan', 'A_step_by_step_guide_to_applying_for_an_instant_business_loan::index');
$routes->get('/five-ways-your-business-loan-gives-you-tax-benefits', 'Five_ways_your_business_loan_gives_you_tax_benefits::index');

