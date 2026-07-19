@extends('layouts.frontend-app')

@section('content')

    <div data-v-35482f40="" class="bg">
        <div data-v-ab94d572="" data-v-35482f40="" style="position: fixed; z-index: 5; top: 0px; width: 100%; max-width: 450px;">
            <div data-v-ab94d572="" style="display: flex; align-items: center; justify-content: space-between; padding: 0px 20px; background: rgb(255, 255, 255); height: 50px; box-shadow: rgba(0, 0, 0, 0.2) 0px 0px 5px 1px;">
                
                <div data-v-ab94d572="" style="display: flex; align-items: center;">
                    <img data-v-ab94d572="" id="popupOpenIcon" src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAEgAAABICAYAAABV7bNHAAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAACVSURBVHgB7dixDYMwEIbRP5kgmRhvQDJCJkw2ICDkDlO4QvCedJUrX3HFlwAAAHA0wzzfeaaTzvK3MZ3GJNNFprSWcEvbst1HruE3z3Pr4R527S3onev4pNMr5z/SJQAAAABUQ0T7JtE+on0l2vcS7VeifdpHugQAAACAaoho3yTaR7SvRPteov1KtE/7SJcAAABwKH+2vw6NREt6DQAAAABJRU5ErkJggg==" alt="" style="width: 25px;">
                    <a href="/index">
                        <img data-v-ab94d572=""  src="/img/ctlogoblack.png" alt="" style="width: 100%;height:35px; margin-left: 15px;">
                    </a>
                </div>

                <div data-v-ab94d572="" style="display: flex; align-items: center;">
                    <a href="/select-usdt">
                        <img data-v-ab94d572="" src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAEgAAABJCAYAAACesWDiAAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAP7SURBVHgB7ZuBcdswDEV/ex3AGxQbNN2AI2QDsxPEncDqBGknkDdIN2A2SDeQO4HTCVKptu4clQBBkZblmO8Od4lNQCQEgiQsAYVCoVAoFAqFwowh5WcXiW3loZWmlZeZSNcXd+jb2bjBvJwiOYswMZ1zdpi/c3rZHfo8CYTLiBxfJC0wATWAlwsVh0jeIY67Vr57Pt+28qOVX9DZuGVsfDn8vW7FeNo8tvINYehggzzffYV/DMkQ+DtDGWzYo3Y3QjsDHZyNk+WjhrlgpTfB2qg9bSuk55JVBhsq7pE+p+/Ad5Y87RfgHXoPPS6DDRGLuIH56Npx2wIr6BmkTzUSrn2LRAj8XbTQU0M/tYZ8Z3SfoOcWfD4iJOAYwzGrgE3snDTVKujhHO0wkjX4qaWFwA9uFWHHID0CFpn68g8CP/cpwk6N9OnR84D0CJCOSEZrJJenLfI4+bhfuwz9Sl76ubuuSag9hDx5Ywg3uNhk6xg7waWfwHuXoOdesJMKN7iYqSbNkldR9GGgaBiDz9gnbS2W+XyLuEiMwWCfp56V7bfw3/RuS7Dp/xk6yKfQcYM85xeD05K88cPAB++lL6+Uj8f/DB2kDc+3zB/pSwN+ab4WeZVKfAUzBz5XPCLMAv58tT1IDlKvYZjPu4LfZwSQilWaEgGnH7MMh6iZaxiF7hr8+AhKrGBkrdB3UOwxRkIYv8eSnBN9HqsEY8uArmH0KqRjGds2oLcEP54KI+FKBJq67o7RS42iBvHRIx1Skwv4DnxIk6BXMXopmznD2KwFHQJ/rBhTVfgP6dzSgI+IBfIna67kQUx7wri+R0MYdxe4ARmM60Osw58wLvpHIc3jmtExyDfva8QlZ66ikFyHluCK352sGR2HPMm6gT8SfKyFfuY40IqshIuvItrnqE5aT9s7oX8VJqISOmEGbblSacwK4qBLzgYzcE7PBvo5zu2nDMJwR5d60I7A58gNzkAXGdpVwiB+BeqpEXYuQV5ls/4OHwNB3zHHtFsE7HM3oCe0TyOcGQIf2scRwq2AlWDbIpycub3WLJzToymRcMl6J9j1RcZx9KyF6+aooWfFgu/s+tCmQjif9BjIyVlyTnTpYioq8J1eIu58Jp27lsJ1KsycUInEITwlCLwjpemcXLqYCs4JnZMswne+Fto00EfhbAktvZzz+iU/VrfBGfc6YyHEP3DeJVcbqdPggn/wjH1lwYGfnlzUES4cg7iIiJGTly6mQiqRjJUKb4wKxTlBNkh3zgZvGKlEopEsP9PMHcK4980aXNHzS4Q4J12Vc3q0e6RJX6ecGwQ5khzO7JzYNw5PhcF+0/cJ+8cAf7fyE7oHtgqFQqFQKBTG8Be7rhyTHOSdsAAAAABJRU5ErkJggg==" alt="" style="width: 25px;">
                    </a>
                    <a href="/credit/score">
                        <img data-v-ab94d572="" src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAEgAAABJCAYAAACesWDiAAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAR2SURBVHgB7ZyNcdNAEIUfDAWYClgqIFSAqIBQQUQFCRVYVJBQgU0FTgd2B4QKrFSAqQBu56QZcd7T/eikkxN/MzsTK5IsPe3b+9ElwJkzZ87k4wXyslBxqYJUvDF+96jioYkazwgW5UbFVsVfz+B9S2ghnyyFipWK3/AXRopVc64nAalYYrgoUuyhxSKcGDEWam+4GyHH/sQJWLBAmIV4v21z3EI436L53RphYvE1XGImEMItxKJwhi0Cvof3LRGWlXtktCAh7GJZwAppiiupuEOYDScVitPXJ2O6FhqLAv4W5Ou5wchceVxIjIWGEmLBJUbiAm4LXSA/BLcFkxdxsnwhC1NivpSwX3fSDL+F3EoQ5g9BFmmFRBDkNCWcDgS5YXFm0Uu4KYRt33BaI+xaxXdhe5JWbYtj/xJOD84WM4u2SIB50nukp22mK+inWmAc1jh+2IMxfVshHQR734UL6xJpuUFEHXIxlkC+PfKUrWUpnP9N3wE+RXoMCLqZ9Xl6vO8GmcglENsqJLW5h14hAzkEKnBsmYOKzypeq3gL3Y0wuUYGcggkjYNYHG4dWagaOlvMfgtn3ORjvRwCmUWRX+vshP2k7sSzEMiXg+e2Uckh0KPxmbOChP2uhG3PQiDJOtyqtfbhWsMF2Rwn1ZCtOCqvMD076Julzjb+mV/dtBkidQF+IAO5atAXy/YFZHFq6FnCyckl0A5yX0eiVvERGeoPk7MVq6BvvO7ZZ63iPTLOPeWoQV120D3nognuI/2BFmSNTFnTJbdALTtkaKF8mItATLdAHzCD7GFyCtTOIn6C7gOZrRcLxMMQbt53mPEceOoJMxaCZwpD1wzdYvjsX4nACTMfUgpECF/7k3J2scSMZxQJekhBiIcQPtk2iClr0BKyOFxreHz2C/8PNT5AXlzF52C72Xrjk5PCYgTZMhX6s2HR7CMdG5NFJWZqMWmi6yv0zfc154dmH2lYUiCcYFF9BDJvIKbqSxe2gz/3SAMJ2x77DvARqDY+x0x71sK2FfwKNkFeiRHTkXxnfH5AAniawfRtjEhSv4eb7VvL+QrY+0t7hEMYaQlMgTSF+gZ+/Zy9x34lwpHWOF0iEeZTjF3hUSG+kzi0FTWFj8lCKxWOL3SLODiTYv40Ycgq1RXSCG1FWlvDsUQcBD3fs4efMBXie89LpB+yiNhqSKxILUVzbm4MVk3cNdtiGoMu/HZEuubYTHSysXwh3xRhPnC2SbYaUhq8v9hmC94+9ImngK+h7xoJI0Porx1DLTcEtpStAZhEnBbOpDXsIm0wreX6LNXaarIpki59nb+pLNdnqVELsi+EfJa7Rv8DKjATprbcAvYWNaulXLgsV2A4s7eUC8J4lnNZag7dDC9clmMLEPxxWWqDmVrKhWuKY4X+p17A/Q5tVEtN8b87CO6M4dnBh87P1ERfVtTQq2OTzArmhm9UmpmMjZO1lIsSw96sTvKXy7khhAs1dE4omilqUB9coAvot6jm8pca+m2rbaH5mTNnzjx5/gG7TSny6nFjlgAAAABJRU5ErkJggg==" alt="" style="width: 25px; margin-left: 10px;">
                    </a>
                </div>
                
            </div><!---->
        </div>

        <a href="/about-us" data-v-35482f40="" class="title_text">Home
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" role="img" aria-label="Chevron right">
                <path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M9 6l6 6-6 6"/>
            </svg>
            About Us
            @if($detail == 'agreement')
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" role="img" aria-label="Chevron right">
                <path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M9 6l6 6-6 6"/>
            </svg>
            Agreement
            @elseif($detail == 'privacy')
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" role="img" aria-label="Chevron right">
                    <path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M9 6l6 6-6 6"/>
                </svg>
                Privacy
            @endif

        </a>

        <div data-v-35482f40="" style="position: relative; display: flex; align-items: center; justify-content: center; padding: 20px 20px 0px;">
            <img data-v-35482f40="" src="/img/img1.faf8aed8.png" alt="" style="width: 100%;">
            <p data-v-35482f40="" style="position: absolute; color: rgb(255, 255, 255); font-size: 30px; font-weight: bold; padding: 0px 20px;">
                
                @if($detail == 'aboutus')
                    About Us
                @elseif($detail == 'agreement')
                    Agreement
                @elseif($detail == 'privacy')
                Privacy
                @endif
            </p>
        </div>
                
        <div data-v-35482f40="" class="invitationmain">
            @if($detail == 'aboutus')

            <p data-v-35482f40="" class="commonbox1" style=" overflow-wrap: break-word; text-align: left;">
                ⦁ Cartier Gold is an international platform company that provides gold and jewelry buying, selling and trading. Its main goal is to help brands and retailers collect, manage and nationally order transactions.
                <br><br>
                ⦁ Cartier Gold helps merchants conduct cross-border transactions, providing a system mechanism for greater mobility and faster transactions
                <br><br>
                ⦁ The platform provides customized review display options, allowing brands to display customer feedback in an eye-catching way on their website.
                <br><br>
                ⦁ By displaying real user reviews, Cartier Gold helps brands build trust and improve potential customers' purchasing decisions.
                <br><br>
                ⦁ The tool provides data analysis to help brands and retailers gain insights into customer feedback and identify product strengths and weaknesses.
                <br><br>
                ⦁ Cartier Gold can be integrated with agencies and marketing tools in different countries to help brands manage customer transactions in cross-border channels.
                <br><br>
                ⦁ Improve conversion rate: Showing positive customer reviews can often increase the trust of potential customers, thereby increasing conversion rates.
                <br><br>
                ⦁ Understand customer needs: By analyzing reviews, brands can better understand consumer needs and preferences to improve products and services.
                <br><br>
                ⦁ Enhance awareness and exposure: Make more gold and jewelry designs known to more people and increase transaction volume on international platforms.
            </p>


            @elseif($detail == 'agreement')
             <p data-v-35482f40="" class="commonbox1" style=" overflow-wrap: break-word; text-align: left;">
                Cookies and Related Technologies   <br>
                Cookies are small files of letters and numbers that are stored on your computer by the websites you visit. Cookies enable us to help you in a number of ways; for example, by allowing us to personalize our website by providing you with recommendations based on your browsing history or preferences that you have previously selected. By using our website, you acknowledge and agree to our use of cookies to collect web data, conduct online behavioral advertising campaigns, and enhance the overall customer experience. If you do not consent to the company's use of cookies for these purposes, you may opt-out by modifying the settings of the internet browser you use. However, please note that if you opt out here, certain areas of our website that require the collection of relevant data may not be available to you.
                <br><br><br>

                For our internal purposes, we may use third-party web analytics services to track certain information related to your use of our website. Our website uses Google Analytics, a web traffic analysis service provided by Google Inc. ("Google"). Please see //www.google.com/policies/privacy/partners to learn more about how Google uses data when you use our website and how to control the information sent to Google. You can prevent Google from collecting and processing data by using the Google Ads settings page or by downloading and installing its browser add-on (https://tools.google.com/dlpage/gaoptout).
                <br><br><br>

                We use the following cookies:   <br>
                (a) Strictly Necessary Cookies. These are cookies that are required for our website to function. For example, they include cookies that enable you to log in to secure areas of our website, use your shopping cart or use electronic billing services.
                   <br><br>
                (b) Analytics/performance cookies. They allow us to identify and count the number of visitors and to see how visitors move around our website as they use our website. This helps us improve the way our site works, for example, making sure users can easily find what they're looking for.
                   <br><br>
                (c) Functional cookies. These are used to identify you when you return to our website. This enables us to personalize our content for you, greet you by name and remember your preferences (for example, your chosen language or region).
                       <br><br>
                (d) targeting cookies. These cookies record your visit to our website, the pages you visit and the links you follow. We will use this information to make our website and the advertisements displayed on it more relevant to your interests. For this purpose, we may also share this information with third parties.
                </p>
            @elseif($detail == 'privacy')
                <p data-v-35482f40="" class="commonbox1" style=" overflow-wrap: break-word; text-align: left;">
                    When and why discloses personal information <br>
                    Except as otherwise provided in this Privacy Policy, we will not sell, trade, rent or otherwise share the personal information we collect with third parties for marketing purposes unless you request or authorize us to do so. We may disclose your personal information to third parties who may only use personal information for the purposes described above: <br>
                    (a) Affiliates (for example, subsidiaries and other companies owned or controlled by Platform Companies); <br>
                    (b) We engage service providers to provide limited administrative and communication services on our behalf, such as website hosting, processing and deposits, withdrawals, Order review services and providing customer support. The Platform does not authorize these service providers to use your personal information except to provide those services we request. We provide your personal information to service providers to complete your purchase of platform service products. The service providers mentioned in this paragraph may be located in or outside Singapore. In this regard, by accepting this Privacy Policy or continuing to access or use our website or mobile application, you are deemed to have agreed and agreed that such service providers may, to the extent necessary, provide you with services through our website on behalf of , collect, use, disclose and/or process information about you; <br>
                    (c) our legal advisers or other professional advisers; <br>
                    (d) third parties necessary to conduct a merger, acquisition or otherwise; to support the sale or transfer of business assets; to exercise our rights or to protect our property; to protect the rights, property or safety of others, to investigate fraud, and to respond to government requests ; or as needed to support audit, compliance and corporate governance functions. If a Platform Company is involved in a merger, acquisition or sale of all or part of its assets, you will be notified of any changes in the ownership or use of your personal information, as well as any changes you may have regarding your personal information, through a Platform System announcement and/or a prominent notice on our website any choices made by the information; and  <br>
                    (e) necessary third parties or authorities to defend themselves in litigation or regulatory action, and when required or advised by law to do so, such as in response to a subpoena or similar legal process, including law enforcement agencies, regulatory agencies, and Singapore and our operations the courts of other countries in which it is located.

                    <br> <br>
                    Collection and use of information about your computer <br>
                    By using the services or software on our website and mobile applications, you expressly consent to the transfer and use of such information as set forth herein. If you do not agree to this, please do not continue to use the service and you may choose to delete or delete any personal information we have collected at any time by contacting us on [Live Customer Service].
                    <br> <br>

                    These services use Internet protocols to send computer information to appropriate systems, such as: <br>
                    (a) your Internet Protocol address; <br>
                    (b) the type of operating system; <br>
                    (c) browser and name and version; <br>
                    (d) your hardware information; <br>
                    (e) your region and language settings; <br>
                    (f) the software version you are using; and <br>
                    (g) the language code of the device on which you install the software. <br>

                    <br> <br> 
                    The platform uses this information to provide you with other features and services. The platform may use computer information to improve our services. We may also share such non-personal information with others, such as hardware and software vendors. They may use this information to improve the way their products work on our services.
                </p>
            @else
                <p>Invalid page detail.</p>
            @endif

        </div>
        <style>
            .sk {
                background: c00017 !important;
            }
        </style>        
            
        <footer class="footer sk">
            <div class="footer-logo"><img src="/img/ctlogo.png" height="65px"></div>
            <div class="footer-links">
                <a href="#">Terms & Conditions</a>
                <a href="#">Privacy</a>
            </div>
        </footer>

    </div>

@endsection