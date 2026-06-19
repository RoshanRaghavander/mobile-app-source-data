"use client";
import cardBg from "@/assets/dashboard/virtual-card/balence-topup-bg.png";
import cardChip from "@/assets/dashboard/virtual-card/chip-image.svg";
import visaLogo from "@/assets/dashboard/virtual-card/visa-logo.svg";
import AddBillingModal from "@/components/common/AddBillingModal";
import Badge from "@/components/common/Badge";
import LoadingSpinner from "@/components/common/LoadingSpinner";
import NoDataFound from "@/components/common/NoDataFound";
import { useSettings } from "@/context/settingsContext";
import { useT } from "@/context/TranslationContext";
import ApiPath from "@/network/api/apiPath";
import NetworkService from "@/network/service/networkService";
import { getSettingValue } from "@/utils/utils";
import { Icon } from "@iconify/react";
import Image from "next/image";
import Link from "next/link";
import { useEffect, useState } from "react";
import { toast } from "react-toastify";

const VirtualCardDetails = ({ cardId }) => {
  const network = new NetworkService();
  const [showAddBalanceModal, setAddBalanceModal] = useState(false);
  const [showNumber, setShowNumber] = useState(false);
  const [amount, setAmount] = useState("");
  const [cardData, setCardData] = useState({});
  const [loading, setLoading] = useState(false);
  const [topupLoading, setTopupLoading] = useState(false);
  const [hasFetched, setHasFetched] = useState(false);
  const [transactions, setTransactions] = useState([]);
  const [transactionsLoading, setTransactionsLoading] = useState(false);
  const { settings } = useSettings();
  const t = useT();
  const minLimit = settings
    ? getSettingValue(settings, "min_card_topup")
    : null;

  const maxLimit = settings
    ? getSettingValue(settings, "max_card_topup")
    : null;
  const cardBgImage = getSettingValue(settings, "card_bg_image");

  // fetch card details
  const fetchCardDetails = async () => {
    try {
      setLoading(true);
      const res = await network.get(ApiPath.virtualCardDetails(cardId));
      setCardData(res?.data?.data || {});
    } finally {
      setLoading(false);
    }
  };

  // fetch transactions
  const fetchTransactions = async () => {
    try {
      setTransactionsLoading(true);
      const res = await network.get(
        ApiPath.virtualCardTransactions(cardData?.card_id),
      );
      setTransactions(res?.data?.data || []);
    } finally {
      setTransactionsLoading(false);
      setHasFetched(true);
    }
  };

  // handle transaction table sync
  const handleTransactionTableSync = async () => {
    try {
      setTransactionsLoading(true);
      const res = await network.get(
        ApiPath.virtualCardTransactions(cardData?.card_id, {
          sync: true,
        }),
      );
      setTransactions(res?.data?.data || []);
    } finally {
      setTransactionsLoading(false);
    }
  };

  useEffect(() => {
    fetchCardDetails();
  }, []);

  useEffect(() => {
    if (cardData?.card_id) {
      fetchTransactions();
    }
  }, [cardData?.card_id]);

  const cardHolderName = cardData?.card_holder?.name || "Unnamed Card";
  const cardNumber = cardData?.card_number || "0000000000000000";
  const expiryMonth = String(cardData?.expiration_month || 12).padStart(2, "0");
  const expiryYear = String(cardData?.expiration_year || 2030).slice(-2);
  const cvc = cardData?.cvc || "000";
  const status = cardData?.status;
  const currency = (cardData?.currency || "usd").toUpperCase();
  const spendingLimit = cardData?.amount || 0;
  const billingAddress = cardData?.card_holder
    ? `${cardData.card_holder?.address || ""} ${
        cardData.card_holder?.city || ""
      }, ${cardData.card_holder?.state || ""} - ${
        cardData.card_holder?.country || ""
      } ${cardData.card_holder?.postal_code || ""}`
    : "No billing address found";
  const createdDate = cardData?.created_at
    ? new Date(cardData.created_at).toLocaleDateString("en-US", {
        year: "numeric",
        month: "short",
        day: "numeric",
      })
    : "N/A";

  const maskNumber = (num = "") => {
    const clean = num.replace(/\s/g, "");
    if (!clean) return "**** **** **** ****";
    const visible = clean.slice(-4);
    const masked = "*".repeat(clean.length - 4);
    return (masked + visible).match(/.{1,4}/g).join(" ");
  };

  // handle top up
  const handleTopup = async () => {
    if (!amount) return;
    if (amount < minLimit) {
      toast.error(`Minimum topup amount is ${minLimit} ${currency}`);
      return;
    }
    if (amount > maxLimit) {
      toast.error(`Maximum topup amount is ${maxLimit} ${currency}`);
      return;
    }

    try {
      setTopupLoading(true);
      const res = await network.post(ApiPath.virtualCardTopup(cardId), {
        amount,
      });
      if (res.status === "completed") {
        toast.success(res.data.message);
        setAddBalanceModal(false);
        setAmount("");
        fetchCardDetails();
      }
    } finally {
      setTopupLoading(false);
    }
  };

  const handleCardStatus = async () => {
    try {
      const res = await network.post(ApiPath.virtualCardStatus(cardId), {
        status: status === "active" ? "inactive" : "active",
      });
      if (res.status === "completed") {
        toast.success(res.data.message);
        fetchCardDetails();
      }
    } finally {
    }
  };

  return (
    <div>
      <Link
        href="/dashboard/virtual-card"
        className="text-user-text text-[14px] font-bold flex items-center gap-2 hover:underline hover:text-user-primary transition-all duration-300 ease-in-out mb-3"
      >
        <Icon icon="lucide:arrow-left" width="20" height="20" />
        {t("allVirtualCard.back")}
      </Link>

      <div className="max-w-[514px] mx-auto">
        {loading ? (
          <>
            <div className="rounded-2xl min-h-[250px] w-full h-full p-[16px] relative bg-gray-200 animate-pulse">
              <div className="flex justify-between mb-[30px]">
                <div className="w-[38px] h-[25px] bg-gray-300 rounded"></div>
                <div className="w-[38px] h-[25px] bg-gray-300 rounded"></div>
              </div>

              <div className="mb-[30px]">
                <div className="h-5 w-[180px] bg-gray-300 rounded mb-[16px]"></div>
                <div className="h-6 w-[220px] bg-gray-300 rounded"></div>
              </div>

              <div className="flex justify-between items-center">
                <div>
                  <div className="h-4 w-[90px] bg-gray-300 rounded mb-1"></div>
                  <div className="h-5 w-[70px] bg-gray-300 rounded"></div>
                </div>

                <div>
                  <div className="h-4 w-[60px] bg-gray-300 rounded mb-1"></div>
                  <div className="h-5 w-[60px] bg-gray-300 rounded"></div>
                </div>

                <div className="h-[30px] w-[90px] bg-gray-300 rounded-[10px]"></div>
              </div>
            </div>

            <div className="mt-[30px]">
              <div className="h-6 w-[140px] bg-gray-300 rounded mb-4 animate-pulse"></div>

              <div className="flex justify-between items-center mb-5 animate-pulse">
                <div>
                  <div className="h-5 w-[100px] bg-gray-300 rounded mb-2"></div>
                  <div className="h-4 w-[120px] bg-gray-300 rounded"></div>
                </div>

                <div className="text-end">
                  <div className="h-5 w-[120px] bg-gray-300 rounded mb-2 ml-auto"></div>
                  <div className="h-4 w-[90px] bg-gray-300 rounded ml-auto"></div>
                </div>
              </div>

              <div className="mb-8">
                <div className="h-5 w-[160px] bg-gray-300 rounded mb-2 animate-pulse"></div>
                <div className="h-4 w-full bg-gray-300 rounded"></div>
              </div>

              <div className="space-y-4 animate-pulse">
                <div className="flex justify-between">
                  <div className="h-4 w-[130px] bg-gray-300 rounded"></div>
                  <div className="h-4 w-[80px] bg-gray-300 rounded"></div>
                </div>

                <div className="flex justify-between">
                  <div className="h-4 w-[100px] bg-gray-300 rounded"></div>
                  <div className="h-6 w-[90px] bg-gray-300 rounded"></div>
                </div>

                <div className="flex justify-between">
                  <div className="h-4 w-[120px] bg-gray-300 rounded"></div>
                  <div className="h-4 w-[120px] bg-gray-300 rounded"></div>
                </div>
              </div>

              <div className="mt-[30px]">
                <div className="h-[50px] w-full rounded-lg bg-gray-300 animate-pulse"></div>
              </div>
            </div>
          </>
        ) : (
          <>
            <div
              className="rounded-2xl min-h-[250px] bg-no-repeat w-full h-full bg-cover"
              style={{
                backgroundImage: `url(${cardBgImage})`,
              }}
            >
              <div className="relative z-[2] p-[16px]">
                <div className="flex justify-between items-center mb-[30px]">
                  <div className="w-[38px] h-auto">
                    <Image src={cardChip} alt="card-chip" />
                  </div>
                  <div className="w-[38px] h-auto">
                    <Image src={visaLogo} alt="visa-logo" />
                  </div>
                </div>

                <div className="mb-[30px]">
                  <h5 className="text-white text-[18px] font-semibold mb-[16px]">
                    {cardHolderName}
                  </h5>

                  <div className="flex gap-2 items-center">
                    <p className="text-white text-[18px] font-medium">
                      {showNumber
                        ? cardNumber.match(/.{1,4}/g)?.join(" ")
                        : maskNumber(cardNumber)}
                    </p>

                    <button onClick={() => setShowNumber(!showNumber)}>
                      <Icon
                        icon={
                          showNumber ? "humbleicons:eye-off" : "humbleicons:eye"
                        }
                        width="24"
                        height="24"
                        className="text-white cursor-pointer"
                      />
                    </button>
                  </div>
                </div>

                <div className="flex justify-between items-center">
                  <div>
                    <p className="text-white text-[14px] font-medium mb-1">
                      {t("allVirtualCard.expiryDate")}
                    </p>
                    <p className="text-white text-[16px] font-medium">
                      {expiryMonth}/{expiryYear}
                    </p>
                  </div>

                  <div>
                    <p className="text-white text-[14px] font-medium mb-1">
                      CVC
                    </p>
                    <p className="text-white text-[16px] font-medium">{cvc}</p>
                  </div>

                  <div>
                    <Badge status={status} />
                  </div>
                </div>
              </div>
            </div>

            <div className="mt-[30px]">
              <div className="border-b border-user-input-border mb-3.5 pb-3.5">
                <div className="flex justify-between items-center">
                  <h4 className="text-user-text text-[18px] font-bold">
                    {t("allVirtualCard.cardDetails")}
                  </h4>
                  <button
                    className={`h-[30px] px-[10px] ${
                      status === "active" ? "bg-user-error" : "bg-user-primary"
                    } rounded-[10px] font-semibold text-sm flex items-center justify-center text-white`}
                    onClick={handleCardStatus}
                  >
                    {status === "active" ? "Deactivate Now" : "Active Now"}
                  </button>
                </div>
              </div>

              <div className="flex justify-between items-center gap-2 mb-4">
                <div>
                  <h6 className="text-user-text text-[18px] font-bold mb-1">
                    {t("allVirtualCard.cardType")}
                  </h6>
                  <p className="text-user-paragraph text-[14px] font-medium">
                    {cardData?.type}
                  </p>
                </div>

                <div>
                  <h6 className="text-user-success text-[18px] font-bold mb-1 text-end">
                    {t("allVirtualCard.spendingLimit")}
                  </h6>
                  <p className="text-user-paragraph text-[14px] font-medium text-end">
                    {spendingLimit} {currency}
                  </p>
                </div>
              </div>

              <div className="mb-8">
                <h6 className="text-user-text text-[18px] font-bold mb-1">
                  {t("allVirtualCard.billingAddress")}
                </h6>
                <p className="text-user-paragraph text-[14px] font-medium">
                  {billingAddress}
                </p>
              </div>

              <div className="space-y-4">
                <div className="flex justify-between items-center">
                  <h6 className="text-user-paragraph text-[14px] font-semibold">
                    {t("allVirtualCard.cardCurrency")}
                  </h6>
                  <p className="text-user-paragraph text-[14px] font-semibold">
                    {currency}
                  </p>
                </div>

                <div className="flex justify-between items-center">
                  <h6 className="text-user-paragraph text-[14px] font-semibold">
                    {t("allVirtualCard.cardCreated")}
                  </h6>
                  <p className="text-user-paragraph text-[14px] font-semibold">
                    {createdDate}
                  </p>
                </div>
              </div>

              <div className="mt-[30px]">
                <button
                  className="group primary-button w-full"
                  onClick={() => setAddBalanceModal(true)}
                >
                  <span className="primary-button-hover-effect"></span>
                  <span className="primary-button-text">
                    {t("allVirtualCard.addBalance")}
                  </span>
                </button>
              </div>
            </div>
          </>
        )}
      </div>

      <div className="mt-10">
        <div className="flex justify-end">
          <button
            className="group primary-button primary-button-md"
            onClick={handleTransactionTableSync}
          >
            <span className="primary-button-hover-effect"></span>
            <span className="primary-button-text">
              {t("allVirtualCard.sync")}
            </span>
          </button>
        </div>
        <div className="border border-user-input-border rounded-[20px] p-[20px] mt-5">
          <div className="max-w-full overflow-x-auto">
            <div className="common-table min-w-[1020px]">
              <div className="full-table">
                <table className="w-full whitespace-nowrap">
                  <thead className="table-head">
                    <tr className="table-head-tr">
                      <th className="table-th table-th-first">
                        {t("allVirtualCard.created")}
                      </th>
                      <th className="table-th">{t("allVirtualCard.amount")}</th>
                      <th className="table-th">
                        {t("allVirtualCard.currency")}
                      </th>
                      <th className="table-th table-th-last">
                        {t("allVirtualCard.status")}
                      </th>
                    </tr>
                  </thead>

                  <tbody className="table-body">
                    {transactionsLoading ? (
                      <tr>
                        <td colSpan="7" className="text-center pt-5">
                          <div className="flex justify-center items-center">
                            <LoadingSpinner />
                          </div>
                        </td>
                      </tr>
                    ) : hasFetched && transactions.length === 0 ? (
                      <tr>
                        <td colSpan="7" className="py-[40px] text-center">
                          <NoDataFound message="No Transactions Found" />
                        </td>
                      </tr>
                    ) : (
                      transactions.map((transaction, index) => {
                        const { icon, bg } = getUserTransactionIcon(
                          transaction.type,
                        );
                        return (
                          <tr
                            className="table-body-tr last:!border-0"
                            key={index}
                          >
                            <td className="table-td">
                              <span className="text-[13px] text-user-text font-semibold">
                                {transaction?.created_at}
                              </span>
                            </td>
                            <td className="table-td">
                              <span className="text-[13px] text-user-text font-semibold">
                                {transaction?.amount} {transactions?.currency}
                              </span>
                            </td>
                            <td className="table-td">
                              <span className="text-[13px] text-user-paragraph font-semibold">
                                {transaction?.currency}
                              </span>
                            </td>
                            <td className="table-td">
                              <Badge status={transaction?.status} />
                            </td>
                          </tr>
                        );
                      })
                    )}
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>

      <AddBillingModal
        isOpen={showAddBalanceModal}
        onClose={() => setAddBalanceModal(false)}
        title={t("allVirtualCard.cardBalanceTopUp")}
        footer={
          <button
            className="group primary-button w-full"
            disabled={topupLoading}
            onClick={handleTopup}
          >
            <span className="primary-button-hover-effect"></span>
            <span className="primary-button-text">
              {topupLoading
                ? t("allVirtualCard.topingUp")
                : t("allVirtualCard.topUpNow")}
            </span>
          </button>
        }
      >
        <div>
          <div
            className="rounded-2xl bg-cover bg-no-repeat w-full h-full bg-center p-[16px] relative flex justify-center items-center"
            style={{
              backgroundImage: `url(${cardBg.src})`,
            }}
          >
            <div>
              <h3 className="text-white text-[20px] font-bold text-center mb-2">
                Main Wallet
              </h3>
              <p className="text-white text-[16px] font-medium text-center">
                ${spendingLimit} {currency}
              </p>
            </div>
          </div>

          <div className="mt-[30px]">
            <div>
              <div className="grid grid-cols-12">
                <div className="col-span-12">
                  <label className="user-label">
                    {t("allVirtualCard.amount")}{" "}
                    <span className="text-red-500">*</span>
                  </label>
                  <input
                    type="number"
                    className="user-input"
                    value={amount}
                    onChange={(e) => setAmount(e.target.value)}
                  />
                  <p className="text-red-500 text-[13px] font-medium mt-1">
                    {t("allVirtualCard.minLimit")} {minLimit} {currency} |{" "}
                    {t("allVirtualCard.maxLimit")} {maxLimit} {currency}
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </AddBillingModal>
    </div>
  );
};

export default VirtualCardDetails;
