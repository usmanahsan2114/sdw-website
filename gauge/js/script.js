import FlightIndicators from '../esm/module-flight-indicators.mjs'

const airspeedElement = document.querySelector('#airspeed')
const attitudeElement = document.querySelector('#attitude')
const altimeterElement = document.querySelector('#altimeter')
const coordinatorElement = document.querySelector('#coordinator')
const headingElement = document.querySelector('#heading')
const verticalElement = document.querySelector('#vertical')

const airspeed = new FlightIndicators(airspeedElement, FlightIndicators.TYPE_AIRSPEED)
const attitude = new FlightIndicators(attitudeElement, FlightIndicators.TYPE_ATTITUDE)
const altimeter = new FlightIndicators(altimeterElement, FlightIndicators.TYPE_ALTIMETER)
const coordinator = new FlightIndicators(coordinatorElement, FlightIndicators.TYPE_TURN_COORDINATOR)
const heading = new FlightIndicators(headingElement, FlightIndicators.TYPE_HEADING)
const vertical = new FlightIndicators(verticalElement, FlightIndicators.TYPE_VERTICAL_SPEED)

// Update at much slower rate for very smooth, slow movement
let increment = 0
setInterval(function () {
    // Airspeed update - even slower changes
    airspeed.updateAirSpeed(80 + 80 * Math.sin(increment / 60))
    // airspeed.resize(600)

    // Attitude update - much slower changes
    attitude.updateRoll(30 * Math.sin(increment / 40))
    attitude.updatePitch(50 * Math.sin(increment / 60))
    // attitude.resize(600)

    // Altimeter update - much slower changes
    altimeter.updateAltitude(2 * increment);
    altimeter.updatePressure(1000 + 3 * Math.sin(increment / 150))
    // altimeter.resize(600)
    // altimeter.showBox()

    // TC update - faster changes - note that the TC appears opposite the angle of the attitude indicator, as it mirrors the actual wing up/down position
    coordinator.updateCoordinator((30 * Math.sin(increment / 25)) * -1)
    // coordinator.resize(600)

    // Heading update - much slower changes
    heading.updateHeading(increment / 4)

    // Vertical speed update - even slower changes
    vertical.updateVerticalSpeed(2 * Math.sin(increment / 60))
    increment++
}, 200) // Increased to 200ms for much slower updates