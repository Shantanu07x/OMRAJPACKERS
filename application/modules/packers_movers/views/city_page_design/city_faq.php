<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

$city_name = !empty($city) ? $city : (!empty($state) ? $state : 'Bihar');
$comp_name = !empty($company3) ? $company3 : 'Omraj Packers and Movers';

if (!empty($state) && strcasecmp(trim($state), 'Bihar') === 0) {

    // Bihar-only FAQs
    $faqs = [
        [
            'q' => "How early should I book packers and movers in $city?",
            'a' => "As early as you can, and earlier for the flood season and busy dates."
        ],
        [
            'q' => "Do you move goods within Bihar, from north Bihar to south Bihar?",
            'a' => "Yes. We handle local and domestic shifting. Share both addresses and the date, and we map the route."
        ],
        [
            'q' => "Can you move my goods from $city to Delhi, Kolkata or Mumbai?",
            'a' => "Yes. Give us both addresses and your date, and we choose the route with you."
        ],
        [
            'q' => "Can you only pack my goods while I arrange the transport?",
            'a' => "Contact us to check whether this is available for your location."
        ],
        [
            'q' => "Do you move cars and bikes from $city?",
            'a' => "Yes. Car and bike transportation can be booked with your house shifting."
        ],
         [
            'q' => "Can you store my goods?",
            'a' => "Yes. We offer CCTV-monitored short and long-term storage. Ask us for the storage location when you book."
        ],
         [
            'q' => "Is my furniture insured during the move?",
            'a' => "Insurance options are available for eligible consignments. Check the coverage, exclusions and conditions before booking."
        ],
         [
            'q' => "What if my move falls in the monsoon or flood season?",
            'a' => "Tell us your date and both addresses, and we plan the route and loading time with you."
        ]
    ];

} elseif (!empty($state) && strcasecmp(trim($state), ' Jharkhand') === 0) {

    // Jharkhand-only FAQs
    $faqs = [
        [
            'q' => "How much does house shifting cost in Jharkhand?",
            'a' => "The price depends on the size of your home (1 BHK, 2 BHK, 3 BHK), the distance and the packing material. For Ranchi, Jamshedpur, Dhanbad or Bokaro, $comp_name shares a free written quote first."
        ],
        [
            'q' => "Which cities in Jharkhand do you serve?",
            'a' => "We serve Ranchi, Jamshedpur, Dhanbad, Bokaro, Hazaribagh, Deoghar and nearby areas, with pickup and delivery at your door."
        ],
        [
            'q' => "Do you offer transit insurance in Jharkhand?",
            'a' => "Yes. Your furniture, appliances and vehicles are covered during the move, and $comp_name helps with the claim if anything gets damaged."
        ],
        [
            'q' => "Can you shift my office or shop in Jharkhand?",
            'a' => "Yes. We handle office and shop shifting, including files, computers and heavy fittings, and we can plan it around your working hours."
        ],
        [
            'q' => "How early should I book in Jharkhand?",
            'a' => "2 to 4 days ahead is usually enough. For busy dates like month-end or weekends, book a week early."
        ]
    ];

} else {

    // Generic FAQs (any other state / no state)
    $faqs = [
        [
            'q' => "How are moving and packing charges calculated in $city_name?",
            'a' => "Charges depend on the volume of goods (1 BHK, 2 BHK, 3 BHK), distance between origin and destination in or outside $city_name, floor levels, lift availability, and packing quality. $comp_name provides free upfront quotations without any hidden costs."
        ],
        [
            'q' => "Do you provide transit insurance for shifting in $city_name?",
            'a' => "Yes, $comp_name offers 100% comprehensive transit insurance covering your household goods, electronics, and vehicles against any transit risks or accidental damage during the move."
        ],
        [
            'q' => "How early should I book my relocation in $city_name?",
            'a' => "We recommend booking 2 to 4 days in advance. For month-end, weekend, or festive moves in $city_name, booking 5 to 7 days ahead guarantees your preferred moving slot and dedicated transport truck."
        ],
        [
            'q' => "Can you transport my two-wheeler or car from $city_name?",
            'a' => "Absolutely! We provide enclosed car carrier trailers and specialized wooden crating for two-wheelers with door-to-door delivery from $city_name to any location across India."
        ],
        [
            'q' => "Do your team members help in unpacking and rearranging items?",
            'a' => "Yes, our trained crew assists in careful unloading, unpacking, and positioning heavy furniture and large appliances at your new residence in $city_name."
        ]
    ];
}
?>

<!-- City FAQ Section Component -->
<div class="city-card-box p-4 p-md-5 mt-4">
    <div class="d-flex align-items-center gap-2 mb-2">
        <span class="hero-tag-line"></span>
        <span class="hero-tag">FAQS IN <?= strtoupper($city_name) ?></span>
    </div>
    <h3 class="city-section-title-sm mb-2">Frequently Asked Questions in <?= $city_name ?></h3>
    <p class="text-contrast mb-4">Quick answers to common questions about relocation, pricing, and safety in <?= $city_name ?>:</p>

    <div class="accordion custom-faq-accordion" id="cityFaqAccordion">
        <?php foreach ($faqs as $fidx => $faq): ?>
            <div class="accordion-item faq-item mb-3 rounded-3 shadow-sm overflow-hidden border">
                <h4 class="accordion-header" id="cityFaqHead_<?= $fidx ?>">
                    <button class="accordion-button faq-btn <?= $fidx > 0 ? 'collapsed' : '' ?> fw-bold" 
                            type="button" 
                            data-bs-toggle="collapse" 
                            data-bs-target="#cityFaqCollapse_<?= $fidx ?>" 
                            aria-expanded="<?= $fidx === 0 ? 'true' : 'false' ?>" 
                            aria-controls="cityFaqCollapse_<?= $fidx ?>">
                        <span class="faq-q-number me-3 fw-bold"><?= sprintf('%02d', $fidx + 1) ?></span>
                        <span class="faq-q-text flex-grow-1 text-dark"><?= $faq['q'] ?></span>
                    </button>
                </h4>
                <div id="cityFaqCollapse_<?= $fidx ?>" 
                     class="accordion-collapse collapse <?= $fidx === 0 ? 'show' : '' ?>" 
                     aria-labelledby="cityFaqHead_<?= $fidx ?>" 
                     data-bs-parent="#cityFaqAccordion">
                    <div class="accordion-body faq-body text-contrast">
                        <?= $faq['a'] ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
