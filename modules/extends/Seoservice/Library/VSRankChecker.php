<?php
/**
 * Class VSRankChecker
 * @category Module
 * @package Seoservice
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since 7.5
 */

class VSRankChecker {
    public static function doChecking($keyword, $domain, $google, $language) {
        // $initialURL = 'https://www.google.'.$google;
        // echo VSRequest::doGet($initialURL)->body;exit;
        // $cookies = VSRequest::doGet($initialURL)->cookies;//->cookies['NID'];
        // ddd($data);
        // ddd($data->cookies['NID']->);
        // $domain = 'cattuongcorp.com';
        $keyword    = str_replace(' ', '+', trim($keyword));
        $url = 'https://www.google.'.$google.'/search?pws=0&ie=UTF-8&q='.$keyword.'&oq='.$keyword.'&hl='.$language;

        $page = 0;
        // $found = false;
        $position = -1;
        // $c = new Requests_Cookie_Jar();
        while($page <= 30) {
            $page++;
            $start = ($page-1)*10;
            $searchURL = $url.'&start='.$start;
            try {
                $rand_ip = rand(1,254).".".rand(1,254).".".rand(1,254).".".rand(1,254);

                //ddd($rand_ip);
                $data = VSRequest::doGet($searchURL,[
                    // ':authority' => 'www.google.com.vn',
                    // ':method' => 'GET',
                    // ':path' => '/search?q=t%E1%BA%A5m+c%C3%A1ch+nhi%E1%BB%87t+m%C3%A1i+t%C3%B4n&rlz=1C5CHFA_enVN504VN504&ei=HWqDW7OJNcjZhwOWm7O4Dg&start=10&sa=N&biw=1440&bih=344',
                    // ':scheme' => 'https',
                    // 'cookie' => 'NID=137=Uu0N3eMpDIapcRzBeFFphLJBitqO9FH3UtKyBiEMu-ALOn-4uLP9Sos2Lpqr0nyHFlfRekayWJlZu3rylQRk33hBqrnmqK7GyAPhXvfkg9peo_xsIHbjzrHxAlc_PEik',//.$cookie->value,//; 1P_JAR=2018-08-27-03',//; DV=Y3r1JqO3F5sQUE1YFEyngrOSX-CXVxY',//; OGP=-5061451:',
                    // 'cookie' => 'CGIC=EhQxQzVDSEZBX2VuVk41MDRWTjUwNCJVdGV4dC9odG1sLGFwcGxpY2F0aW9uL3hodG1sK3htbCxhcHBsaWNhdGlvbi94bWw7cT0wLjksaW1hZ2Uvd2VicCxpbWFnZS9hcG5nLCovKjtxPTAuOA; _gmb_ga_test=GA1.1.317577881.1517365580; ANID=AHWqTUl9iNSCFhrz81c49z4YorN9H7DkZeE-Yewj2RpbZGzqiqFT9uN05nVhCH02; CONSENT=YES+VN.vi+20170521-09-0; SID=Ygbec4UzVWLWStlx9wzGQODnndefxpNwGJZH0HPTFoReQZ3U4-RA6r9E4GJNTLDpgEBgPw.; HSID=A6vYKr5f9tUi72QZM; SSID=AmjQVI4AM1NqjI2eM; APISID=lOytzUzVr4DLAo2N/AcpRS-MohJIDU16bw; SAPISID=gDFsX2nPxphzHjld/AQ0KgwgzLXyTA0zZc; GOOGLE_ABUSE_EXEMPTION=ID=660a5edd0d5284eb:TM=1535340422:C=r:IP=113.161.72.44-:S=APGng0suKvONnT_JxH_mJKCmFWQXnaP_Fw; NID=137=fdc7K054szWHRDw5uXkZkhI99XCCgAmlvaaIFllMT-kVEZSztmPGlIDsokEzuUT_gMWtBS5VrUKF1sG2DzDACxQkRg9fNSEUcKVepdSxcf-T-Hujg0vp4B4liciiJWPdSiNI-jQjM2axgRQKF0VyC0b6sInLohT_9JpGq4cK856Bbz0T0rpZFDpkNNvsMSYAIcbexN-sW4hpKKhYdwfF_tq5GVpFo5cjYiMqTMBIQmGJ4F8gUWkYkkZmGQAvsjvPyPmStXNQdm_NQ23-gCRdwLpJw8Kc5J-CwcMJO71GesDfj-pglQvdik7-uUBc3f9pYs8pdsb-qVeRwVTl1DGb72jLsNAhmedFpTIhmJhln2PRMzIXOx-HQNWxOF1aLg-hq2qabua1cpJ-C0DchqDldfgxXheXe7VK0TXqJawW3f0LEGTcHb2o2cb-MiuB5h2jCJ-AGfumivlOPSJNLR1oWZB4cqnrFqqDYumQ8RQsD02mN3ZITXx7ZmxsOaGdfOZXQhKUXaFNXXL4-5A9H6zx9kgMmaIEYrzLNlbAxSifopPrfTwRQQRbt-vwJfQanZDwnLuMJB7JcVXjk1xmMkJhE6EnaRAQlPaZQ1yuleSpQ9WeARLjG4k0mxAoYjIJvuVg8nCQWCAH0r5MNs7aGncQ92WDtakgz0tJu3YNQU3T-tASPOVd7tFOpRPWevo; 1P_JAR=2018-08-27-03; UULE=a+cm9sZToxIHByb2R1Y2VyOjEyIHByb3ZlbmFuY2U6NiB0aW1lc3RhbXA6MTUzNTM0MDUxOTIwNzAwMCBsYXRsbmd7bGF0aXR1ZGVfZTc6MTA4MzAwOTA2IGxvbmdpdHVkZV9lNzoxMDY3MjQ5MDA2fSByYWRpdXM6MzkwNjA=',
                    // 'referer' => 'https://www.google.com.vn/',
                    // 'x-client-data' => 'CIm2yQEIorbJAQjBtskBCKmdygEI153KAQjZncoBCKijygE=',
                    // 'Client-IP' => $rand_ip,
                    // 'X-Forwarded-For' => $rand_ip
                ],[
                    'useragent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/68.0.3440.106 Safari/537.36',
                    'cookies' => $cookies,
                    // 'proxy' => [
                    //     'https://113.161.179.101:3128'//'103.15.51.160:8080'
                    // //     'http://zproxy.lum-superproxy.io:22225', 'lum-customer-hl_6318ee72-zone-static', 'ledsof0ek25p'
                    // ]
                ]);
                // ddd($data);
            }
            catch(VSException $e) {
                continue;
            }


            $dom = VSHTML::domLoad($data->body);
            $sites = [];
            $position = $start+1;
            foreach($dom->find('.rc .r a') as $element) {
                $pageURL = $element->href;
                if(VSString::has($pageURL, $domain)) {
                    // ddd($position);
                    return $position;
                }

                $position++;
            }
        }

        return 300;
    }
}
