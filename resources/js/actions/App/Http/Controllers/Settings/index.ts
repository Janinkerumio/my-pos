import ProfileController from './ProfileController'
import StoreProfileController from './StoreProfileController'
import SecurityController from './SecurityController'
const Settings = {
    ProfileController: Object.assign(ProfileController, ProfileController),
StoreProfileController: Object.assign(StoreProfileController, StoreProfileController),
SecurityController: Object.assign(SecurityController, SecurityController),
}

export default Settings