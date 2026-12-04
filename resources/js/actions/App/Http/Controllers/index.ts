import Auth from './Auth'
import DashboardController from './DashboardController'
import PosController from './PosController'
import SalesController from './SalesController'
import ReceiptPrintController from './ReceiptPrintController'
import ProductsController from './ProductsController'
import InventoryController from './InventoryController'
import ShiftsController from './ShiftsController'
import ReportsController from './ReportsController'
import UsersController from './UsersController'
import MasterFileController from './MasterFileController'
import ClientOptionsController from './ClientOptionsController'
import ProductSearchController from './ProductSearchController'
import Settings from './Settings'
import ShiftOpenController from './ShiftOpenController'
import ShiftCashControlController from './ShiftCashControlController'
import CheckoutController from './CheckoutController'
import HeldSaleController from './HeldSaleController'
import SaleActionController from './SaleActionController'
const Controllers = {
    Auth: Object.assign(Auth, Auth),
DashboardController: Object.assign(DashboardController, DashboardController),
PosController: Object.assign(PosController, PosController),
SalesController: Object.assign(SalesController, SalesController),
ReceiptPrintController: Object.assign(ReceiptPrintController, ReceiptPrintController),
ProductsController: Object.assign(ProductsController, ProductsController),
InventoryController: Object.assign(InventoryController, InventoryController),
ShiftsController: Object.assign(ShiftsController, ShiftsController),
ReportsController: Object.assign(ReportsController, ReportsController),
UsersController: Object.assign(UsersController, UsersController),
MasterFileController: Object.assign(MasterFileController, MasterFileController),
ClientOptionsController: Object.assign(ClientOptionsController, ClientOptionsController),
ProductSearchController: Object.assign(ProductSearchController, ProductSearchController),
Settings: Object.assign(Settings, Settings),
ShiftOpenController: Object.assign(ShiftOpenController, ShiftOpenController),
ShiftCashControlController: Object.assign(ShiftCashControlController, ShiftCashControlController),
CheckoutController: Object.assign(CheckoutController, CheckoutController),
HeldSaleController: Object.assign(HeldSaleController, HeldSaleController),
SaleActionController: Object.assign(SaleActionController, SaleActionController),
}

export default Controllers